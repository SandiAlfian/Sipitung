<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dpt_m extends MY_Model
{
    public $table = 'dpt'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('id', 'nik', 'nama', null, null, null, null, null, null, null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('id', 'nik', 'nama'); //set kolom field database pada datatable untuk pencarian
    public $order = array('nama' => 'asc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    public function get_new()
    {
        $record = new stdClass();
        $record->nama = '';
        $record->sex = '';
        $record->usia = '';
        $record->alamat = '';
        $record->rt = '';
        $record->rw = '';
        $record->keterangan = '';

        return $record;
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
        $tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
        $keterangan = isset($_POST['keterangan']) ? $_POST['keterangan'] : NULL;

        if ($tps) {
            $this->db->where('nomor_tps', $tps);
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kelurahan) {
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('kecamatan_id', $kecamatan);
        }

        if ($keterangan == 1) {
            $this->db->where('keterangan', $keterangan);
        } else if ($keterangan == 2) {
            $this->db->where('keterangan', NULL);
        }

        $this->db->from($this->table);
        $this->db->order_by('nik', 'DESC');
        $this->db->order_by('kecamatan_id', 'ASC');
        $this->db->order_by('kelurahan_id', 'ASC');
        $this->db->order_by('nomor_tps', 'ASC');
        $this->db->order_by('nama', 'ASC');
        $i = 0;
        foreach ($this->column_search as $item) // loop column 
        {
            if ($_POST['search']['value']) // if datatable send POST for search
            {
                if ($i === 0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if (count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if (isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all()
    {
        $this->db->from($this->table);
        $this->db->where('deleted_at', NULL);

        return $this->db->count_all_results();
    }

    //urusan lawan ambil data
    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->where('deleted_at', NULL);
        $this->db->limit($_POST['length'], $_POST['start']);
        $query = $this->db->get();
        return $query->result();
    }

    function get_id($id = null)
    {
        $this->db->where('id', $id);
        $this->db->where('deleted_at', NULL);
        $query = $this->db->get($this->table);
        return $query->row();
    }

    public function insert_data($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function insert_dtdc($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert('dtdc', $data);
        return $this->db->insert_id();
    }

    public function update_data($data = null, $id = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
        return $this->db->affected_rows();
    }

    public function delete_data($id = null)
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, array('deleted_at' => date('Y-m-d H:i:s'), 'deleted_id' => $this->session->userdata('userID')));
        return $this->db->affected_rows();
    }

    // GET
    public function get_dpt_export($nomor = NULL, $kecamatan = NULL, $kelurahan = NULL, $tps = NULL, $keterangan = NULL)
    {
        $urut = ($nomor - 1);
        if ($tps) {
            $this->db->where('nomor_tps', $tps);
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kelurahan) {
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('kecamatan_id', $kecamatan);
        }

        if ($keterangan == 1) {
            $this->db->where('keterangan', $keterangan);
        } else if ($keterangan == 2) {
            $this->db->where('keterangan', NULL);
        }

        $this->db->order_by('nik', 'DESC');
        $this->db->order_by('kecamatan_id', 'ASC');
        $this->db->order_by('kelurahan_id', 'ASC');
        $this->db->order_by('nomor_tps', 'ASC');
        $this->db->order_by('nama', 'ASC');

        $this->db->where('deleted_at', NULL);
        $this->db->limit(50000, $urut);


        $sql = $this->db->get($this->table);
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_dpt_pdf($nomor = NULL, $kecamatan = NULL, $kelurahan = NULL, $tps = NULL, $keterangan = NULL)
    {
        $urut = ($nomor - 1);
        if ($tps) {
            $this->db->where('nomor_tps', $tps);
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kelurahan) {
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('kecamatan_id', $kecamatan);
        }

        if ($keterangan == 1) {
            $this->db->where('keterangan', $keterangan);
        } else if ($keterangan == 2) {
            $this->db->where('keterangan', NULL);
        }

        $this->db->order_by('nik', 'DESC');
        $this->db->order_by('kecamatan_id', 'ASC');
        $this->db->order_by('kelurahan_id', 'ASC');
        $this->db->order_by('nomor_tps', 'ASC');
        $this->db->order_by('nama', 'ASC');

        $this->db->where('deleted_at', NULL);
        $this->db->limit(50000, $urut);


        $sql = $this->db->get($this->table);
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function total_data_dpt($kecamatan = NULL, $kelurahan = NULL, $tps = NULL, $keterangan = NULL)
    {
        if ($tps) {
            $this->db->where('nomor_tps', $tps);
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kelurahan) {
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('kecamatan_id', $kecamatan);
        }

        if ($keterangan == 1) {
            $this->db->where('keterangan', $keterangan);
        } else if ($keterangan == 2) {
            $this->db->where('keterangan', NULL);
        }

        $this->db->select('count(id) total');
        $this->db->where('deleted_at', null);

        $query = $this->db->get('dpt');
        if ($query->num_rows() > 0) {
            $total = $query->row()->total;
            return $total;
        } else {
            return 0;
        }
    }

    public function get_kecamatan()
    {
        $this->db->where('deleted_at', NULL);
        $sql = $this->db->order_by('kecamatan', 'ASC')->get('ref_kecamatan');
        if ($sql->num_rows() > 0) {
            $dropdown['0'] = 'Pilih Kecamatan';
            foreach ($sql->result() as $row) {
                $dropdown[$row->kode] = $row->kecamatan;
            }
            return $dropdown;
        } else {
            $dropdown['0'] = 'Tidak ada data';
            return $dropdown;
        }
    }

    public function get_kelurahan($kecamatan)
    {
        $this->db->where('kecamatan_id', $kecamatan);
        $this->db->where('deleted_at', NULL);
        $sql = $this->db->order_by('kelurahan', 'ASC')->get('ref_kelurahan');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_tps($kelurahan)
    {
        $this->db->where('kelurahan_id', $kelurahan);
        $this->db->where('deleted_at', NULL);
        $sql = $this->db->order_by('tps', 'ASC')->get('ref_tps');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_personil($kecamatan = null, $kelurahan = null, $tps = null)
    {
        if ($tps) {
            $this->db->where('a.tps', $tps);
            $this->db->where('a.kecamatan_id', $kecamatan);
            $this->db->where('a.kelurahan_id', $kelurahan);
        } else if ($kelurahan) {
            $this->db->where('a.kecamatan_id', $kecamatan);
            $this->db->where('a.kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('a.kecamatan_id', $kecamatan);
        }

        $this->db->select('a.*, b.group_id');
        $this->db->from('tim_personil a');
        $this->db->join('tim_personil_group b', 'a.id = b.personil_id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->where('b.group_id', 4);
        $this->db->or_where('b.group_id', 3);
        $this->db->group_by('a.id');
        $this->db->order_by('a.kecamatan_id', 'DESC');
        $this->db->order_by('a.kelurahan_id', 'DESCC');
        $this->db->order_by('a.tps', 'ASC');
        $sql = $this->db->get('tim_personil');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    function cek_nik($nik = null)
    {
        $this->db->where('nik', $nik);
        $this->db->where('deleted_at', NULL);
        $query = $this->db->get($this->table);
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    public function cek_random_nik($nik)
    {
        $this->db->where('nik', $nik);
        $query = $this->db->get($this->table);
        if ($query->num_rows() > 0) {
            return TRUE;
        } else {
            return FALSE;
        }
    }
}
