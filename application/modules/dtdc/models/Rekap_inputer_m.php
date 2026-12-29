<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rekap_inputer_m extends MY_Model
{
    public $table = 'dtdc'; // you MUST mention the table name
    public $primary_key = 'id'; // you MUST mention the primary key
    public $fillable = array(); // If you want, you can set an array with the fields that can be filled by insert/update
    public $protected = array(); // ...Or you can set an array with the fields that cannot be filled by insert/update

    //ajax datatable
    public $column_order = array('b.fullname', null, null); //set kolom field database pada datatable secara berurutan
    public $column_search = array('b.fullname'); //set kolom field database pada datatable untuk pencarian
    public $order = array('b.fullname' => 'asc'); //order baku 

    public function __construct()
    {
        $this->timestamps = TRUE;
        $this->soft_deletes = TRUE;
        parent::__construct();
    }

    //urusan lawan datatable
    private function _get_datatables_query()
    {
        $tanggal  = isset($_POST['tanggal']) ? $_POST['tanggal'] : NULL;

        if ($tanggal) {
            $this->db->where('date(a.created_at)', tgl_default($tanggal));
        }
        
        $this->db->select('count(DISTINCT dpt_id) as jumlah, b.fullname as nama');
        $this->db->from('dtdc a');
        $this->db->join('users b', 'a.created_id = b.id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->order_by('jumlah', 'DESC');
        $this->db->group_by('a.created_id');
        $this->db->group_by('nama');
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
        $this->db->from('dtdc a');
        $this->db->where('a.deleted_at', NULL);
        $this->db->group_by('a.created_id');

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
    public function get_rekap_data($tanggal = null)
    {
        if ($tanggal) {
            $this->db->where('date(a.created_at)', $tanggal);
        }
        
        $this->db->select('count(DISTINCT dpt_id) as jumlah, b.fullname as nama');
        $this->db->from('dtdc a');
        $this->db->join('users b', 'a.created_id = b.id', 'LEFT');
        $this->db->where('a.deleted_at', NULL);
        $this->db->order_by('jumlah', 'DESC');
        $this->db->group_by('a.created_id');
        $this->db->group_by('nama');

        $sql = $this->db->get();
        if ($sql->num_rows() > 0) {
            return $sql->result();
        } else {
            return FALSE;
        }
    }

}
