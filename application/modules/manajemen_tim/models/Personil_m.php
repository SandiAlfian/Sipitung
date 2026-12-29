<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Personil_m extends MY_Model
{
    public $table = 'tim_personil'; // you MUST mention the table name
    public $primary_key = 'a.id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('a.nik', 'a.nama', null, null, null, null, null, null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('a.nik', 'a.nama'); //set kolom field database pada datatable untuk pencarian
    public $order = array('a.id' => 'asc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    public function get_new()
    {
        $record = new stdClass();
        $record->id = '';
        $record->nik = '';
        $record->nama = '';
        $record->panggilan = '';
        $record->sex = '';
        $record->hp = '';
        $record->alamat = '';
        $record->kecamatan_id = '';
        $record->kelurahan_id = '';
        $record->rt = '';
        $record->tps = '';

        return $record;
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;
        $tps        = isset($_POST['tps']) ? $_POST['tps'] : NULL;
        $kategori  = isset($_POST['kategori']) ? $_POST['kategori'] : NULL;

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

        if ($kategori) {
            $this->db->where('b.kategori_id', $kategori);
        }

        $this->db->select('a.*, b.kategori_id');
        $this->db->from('tim_personil a');
        $this->db->join('tim_personil_group b', 'a.id = b.personil_id', 'LEFT');
        $this->db->join('ref_kecamatan c', 'a.kecamatan_id = c.kode', 'LEFT');
        $this->db->join('ref_kelurahan d', 'a.kelurahan_id = d.kode', 'LEFT');
        $this->db->group_by('a.id');
        $this->db->order_by('c.kecamatan', 'ASC');
        $this->db->order_by('d.kelurahan', 'ASC');
        $this->db->order_by('a.tps', 'ASC');
        $this->db->order_by('a.nama', 'ASC');
        $this->db->order_by('b.kategori_id', 'ASC');
        $this->db->where('a.deleted_at', NULL);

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
        $this->db->from('tim_personil a');
        $this->db->where('a.deleted_at', NULL);

        return $this->db->count_all_results();
    }

    //urusan lawan ambil data
    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db->where('a.deleted_at', NULL);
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

    public function insert_users($data = null)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_id'] = $this->session->userdata('userID');
        $this->db->insert('users', $data);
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

    public function update_users($data = null, $username = null)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $data['updated_id'] = $this->session->userdata('userID');

        $this->db->where('username', $username);
        $this->db->update('users', $data);
        return $this->db->affected_rows();
    }

    public function delete_data($id = null)
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, array('deleted_at' => date('Y-m-d H:i:s'), 'deleted_id' => $this->session->userdata('userID')));
        return $this->db->affected_rows();
    }

    public function delete_users($username = null)
    {
        $this->db->where('username', $username);
        $this->db->update('users', array('deleted_at' => date('Y-m-d H:i:s'), 'deleted_id' => $this->session->userdata('userID')));
        return $this->db->affected_rows();
    }

    // Get
    public function get_personil_export($nomor = null, $kecamatan = NULL, $kelurahan = NULL, $tps = NULL, $kategori = NULL)
    {
        $urut = ($nomor - 1);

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

        if ($kategori) {
            $this->db->where('b.kategori_id', $kategori);
        }

        $this->db->select('a.*, b.kategori_id');
        $this->db->from('tim_personil a');
        $this->db->join('tim_personil_group b', 'a.id = b.personil_id', 'LEFT');
         $this->db->join('ref_kecamatan c', 'a.kecamatan_id = c.kode', 'LEFT');
        $this->db->join('ref_kelurahan d', 'a.kelurahan_id = d.kode', 'LEFT');
        $this->db->group_by('a.id');
        $this->db->order_by('c.kecamatan', 'ASC');
        $this->db->order_by('d.kelurahan', 'ASC');
        $this->db->order_by('a.tps', 'ASC');
        $this->db->order_by('a.nama', 'ASC');
        $this->db->order_by('b.kategori_id', 'ASC');
        $this->db->where('a.deleted_at', NULL);
        $this->db->limit(5000, $urut);

        $sql = $this->db->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }
    public function get_personil_pdf($nomor = null, $kecamatan = NULL, $kelurahan = NULL, $tps = NULL, $kategori = NULL)
    {
        $urut = ($nomor - 1);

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

        if ($kategori) {
            $this->db->where('b.kategori_id', $kategori);
        }

        $this->db->select('a.*, b.kategori_id');
        $this->db->from('tim_personil a');
        $this->db->join('tim_personil_group b', 'a.id = b.personil_id', 'LEFT');
         $this->db->join('ref_kecamatan c', 'a.kecamatan_id = c.kode', 'LEFT');
        $this->db->join('ref_kelurahan d', 'a.kelurahan_id = d.kode', 'LEFT');
        $this->db->group_by('a.id');
        $this->db->order_by('c.kecamatan', 'ASC');
        $this->db->order_by('d.kelurahan', 'ASC');
        $this->db->order_by('a.tps', 'ASC');
        $this->db->order_by('a.nama', 'ASC');
        $this->db->order_by('b.kategori_id', 'ASC');
        $this->db->where('a.deleted_at', NULL);
        $this->db->limit(200, $urut);

        $sql = $this->db->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function total_data_personil($kecamatan = NULL, $kelurahan = NULL, $tps = NULL)
    {
        if ($tps) {
            $this->db->where('tps', $tps);
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kelurahan) {
            $this->db->where('kecamatan_id', $kecamatan);
            $this->db->where('kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('kecamatan_id', $kecamatan);
        }

        $this->db->select('count(id) total');
        $this->db->where('deleted_at', null);

        $query = $this->db->get('tim_personil');
        if ($query->num_rows() > 0) {
            $total = $query->row()->total;
            return $total;
        } else {
            return 0;
        }
    }

    public function get_kecamatan()
    {
        $this->db->where('deleted_at', null);
        $sql = $this->db->order_by('kecamatan', 'ASC')->get('ref_kecamatan');
        if ($sql->num_rows() > 0) {
            $dropdown['0'] = 'Kecamatan';
            foreach ($sql->result() as $row) {
                $dropdown[$row->kode] = $row->kecamatan;
            }
            return $dropdown;
        } else {
            $dropdown['0'] = 'Tidak ada data';
            return $dropdown;
        }
    }

    public function get_kode_kelurahan($kode)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('kode', $kode);
        $sql = $this->db->order_by('kelurahan', 'ASC')->get('ref_kelurahan');
        if ($sql->num_rows() > 0) {
            return $sql->row();
        } else {
            return FALSE;
        }
    }

    public function get_kelurahan($kecamatan)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('kecamatan_id', $kecamatan);
        $sql = $this->db->order_by('kelurahan', 'ASC')->get('ref_kelurahan');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_no_tps($kelurahan, $tps)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('kelurahan_id', $kelurahan);
        $this->db->where('tps', $tps);
        $sql = $this->db->order_by('tps', 'ASC')->get('ref_tps');
        if ($sql->num_rows() > 0) {
            return $sql->row();
        } else {
            return FALSE;
        }
    }

    public function get_tps($kelurahan)
    {
        $this->db->where('deleted_at', null);
        $this->db->where('kelurahan_id', $kelurahan);
        $sql = $this->db->order_by('tps', 'ASC')->get('ref_tps');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_kategori()
    {
        $this->db->where('deleted_at', null);
        $sql = $this->db->order_by('kategori', 'ASC')->get('tim_kategori');
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }
    public function get_kategori_id($id)
    {
        $this->db->where('id', $id);
        $this->db->where('deleted_at', null);
        $sql = $this->db->order_by('kategori', 'ASC')->get('tim_kategori');
        if ($sql->num_rows() > 0) {
            return $sql->row()->group_id;
        } else {
            return NULL;
        }
    }

    public function get_kategori_tim()
    {
        $this->db->where('deleted_at', null);
        $query = $this->db->order_by('kategori', 'ASC')->get('tim_kategori');
        if ($query->num_rows() > 0) {
            $dropdown[''] = 'Pilih Kategori Tim';
            foreach ($query->result() as $row) {
                $dropdown[$row->id] = $row->kategori;
            }
        } else {
            $dropdown[''] = 'Belum Ada Kategori Tim Tersedia';
        }
        return $dropdown;
    }

    public function insert_kategori_personil($data = null)
    {
        return $this->db->insert_batch('tim_personil_group', $data);
    }

    public function delete_kategori_personil($personil = null)
    {
        $this->db->where('personil_id', $personil);
        return $this->db->delete('tim_personil_group');
    }

    public function get_tim_personil_group_id($id = null)
    {

        $this->db->select('a.*, b.group');
        $this->db->from('tim_personil_group a');
        $this->db->join('tim_group b', 'a.group_id = b.id', 'LEFT');
        $this->db->where('a.personil_id', $id);
        $this->db->where('b.deleted_at', NULL);
        $query = $this->db->get();
        if ($query->num_rows() > 0) {
            return $query->result();
        } else {
            return FALSE;
        }
    }
}
