<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_pengiriman_qc_m extends MY_Model
{
    public $table = 'ref_tps'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('b.kecamatan', 'c.kelurahan', 'a.tps', null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('b.kecamatan', 'c.kelurahan'); //set kolom field database pada datatable untuk pencarian
    public $order = array('b.kecamatan' => 'asc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;

        if ($kelurahan) {
            $this->db->where('a.kecamatan_id', $kecamatan);
            $this->db->where('a.kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('a.kecamatan_id', $kecamatan);
        }

        $this->db->select('a.*, b.kecamatan, c.kelurahan');
        $this->db->from('ref_tps a');
        $this->db->join('ref_kecamatan b', 'a.kecamatan_id = b.kode', 'LEFT');
        $this->db->join('ref_kelurahan c', 'a.kelurahan_id = c.kode', 'LEFT');
        $this->db->where('a.qc', 1);
        $this->db->order_by('b.kecamatan');
        $this->db->order_by('c.kelurahan');
        $this->db->order_by('a.tps');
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
        $this->db->from('ref_tps a');
        $this->db->where('qc', 1);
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

    // GET
    public function get_kecamatan()
    {
        $this->db->select('a.*');
        $this->db->from('ref_kecamatan a');
        $this->db->join('ref_tps b', 'a.kode = b.kecamatan_id', 'LEFT');
        $this->db->where('b.qc', '1');
        $this->db->where('a.deleted_at', NULL);
        $this->db->group_by('a.kode');
        $sql = $this->db->order_by('a.kecamatan', 'ASC')->get();
        if ($sql->num_rows() > 0) {
            $dropdown[''] = 'Kecamatan';
            foreach ($sql->result() as $row) {
                $dropdown[$row->kode] = $row->kecamatan;
            }
            return $dropdown;
        } else {
            $dropdown['0'] = 'Kecamatan';
            return $dropdown;
        }
    }

    public function get_kelurahan($kecamatan)
    {
        $this->db->select('a.*');
        $this->db->from('ref_kelurahan a');
        $this->db->join('ref_tps b', 'a.kode = b.kelurahan_id', 'LEFT');
        $this->db->where('b.qc', '1');
        $this->db->where('a.deleted_at', NULL);
        $this->db->where('a.kecamatan_id', $kecamatan);
        $this->db->group_by('a.kode');
        $sql = $this->db->order_by('a.kelurahan', 'ASC')->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

    public function get_rekap_data($kecamatan = null)
    {
        $kecamatan  = isset($_POST['kecamatan']) ? $_POST['kecamatan'] : NULL;
        $kelurahan  = isset($_POST['kelurahan']) ? $_POST['kelurahan'] : NULL;

        if ($kelurahan) {
            $this->db->where('a.kecamatan_id', $kecamatan);
            $this->db->where('a.kelurahan_id', $kelurahan);
        } else if ($kecamatan) {
            $this->db->where('a.kecamatan_id', $kecamatan);
        }

        $this->db->select('a.*, b.kecamatan, c.kelurahan');
        $this->db->from('ref_tps a');
        $this->db->join('ref_kecamatan b', 'a.kecamatan_id = b.kode', 'LEFT');
        $this->db->join('ref_kelurahan c', 'a.kelurahan_id = c.kode', 'LEFT');
        $this->db->where('a.qc', 1);
        $this->db->order_by('b.kecamatan');
        $this->db->order_by('c.kelurahan');
        $this->db->order_by('a.tps');
        $this->db->group_by('a.id');


        $this->db->where('a.deleted_at', NULL);

        $sql = $this->db->get($this->table);
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }
}
