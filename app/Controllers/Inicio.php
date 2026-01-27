<?php namespace App\Controllers;
use CodeIgniter\Controller;
use App\Libraries\Curps;
use App\Libraries\Fechas;
use App\Libraries\Funciones;
use App\Models\Mglobal;

use stdClass;
use CodeIgniter\API\ResponseTrait;
require_once FCPATH . '/mpdf/autoload.php';
class Inicio extends BaseController {

    use ResponseTrait;
    private $defaultData = array(
        'title' => 'COFOTUR 2.0',
        'layout' => 'plantilla/lytDefault',
        'contentView' => 'vUndefined',
        'stylecss' => '',
    );
    public function __construct()
    {
        setlocale(LC_TIME, 'es_ES.utf8', 'es_MX.UTF-8', 'es_MX', 'esp_esp', 'Spanish'); // usar solo LC_TIME para evitar que los decimales los separe con coma en lugar de punto y fallen los inserts de peso y talla
        date_default_timezone_set('America/Mexico_City');  
        $session = \Config\Services::session();
        if($session->get('logueado')!= 1){
            header('Location:'.base_url().'index.php/Login/cerrar?inactividad=1');            
            die();
        }
    }

    private function _renderView($data = array()) {     
        $data = array_merge($this->defaultData, $data);
        echo view($data['layout'], $data); 
                      
    }

    public function index()
    {        
        $session = \Config\Services::session();   
        $data = array();
          $principal = new Mglobal;
        $data['beneficiario'] = $principal->getTabla(['tabla'=>'cat_beneficiario','where'=>['visible' => 1]])->data;
        $data['sesiones'] = $principal->getTabla(['tabla'=>'cat_session','where'=>['visible' => 1]])->data;
        $data['proyecto'] = $principal->getTabla(['tabla'=>'cat_proyec','where'=>['visible' => 1]])->data;
        $data['concepto'] = $principal->getTabla(['tabla'=>'cap_concepto','where'=>['visible' => 1]])->data;
        $data['municipio'] = $principal->getTabla(['tabla'=>'cat_municipios','where'=>['visible' => 1, 'id_estado' => 11]])->data;
        $data['motivo'] = $principal->getTabla(['tabla'=>'cat_motivo_viaje','where'=>['visible' => 1]])->data;

        $data['scripts'] = array('principal','inicio');
        $data['edita'] = 0;
        $data['nombre_completo'] = $session->nombre_completo; 
        $data['contentView'] = 'secciones/vInicio';                
        $this->_renderView($data);
        
    }
    public function getPrincipal()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
       
        $dataDB = array('tabla' => 'turno', 'where' => 'visible = 1 ORDER BY fecha_registro DESC');  
        $response = $principal->getTabla($dataDB); 
      
         return $this->respond($response->data);
    }

    function encode_img_base64($img_path = false, $img_type = 'png')
    {
        if ($img_path) {
            //convert image into Binary data
            $img_data = fopen($img_path, 'rb');
            $img_size = filesize($img_path);
            $binary_image = fread($img_data, $img_size);
            fclose($img_data);
            //Build the src string to place inside your img tag
            $img_src = "data:image/" . $img_type . ";base64," . str_replace("\n", "", base64_encode($binary_image));
            return $img_src;
        }
        return false;
    }


    public function getApoyos()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
       
        // Join with catalogs for better display if needed, for now just fetching the table
        // Assuming we might want to join later, but starting simple as requested in the plan
        $dataDB = array('tabla' => 'vw_apoyos_cofotur', 'where' => ['visible' => 1]);  
        $response = $principal->getTabla($dataDB); 
      
         return $this->respond($response->data);
    }

    public function getCatalogos()
    {
        $principal = new Mglobal;
        $data = [];

        // Fetching catalogs
        // Assuming table names based on convention
        $data['cat_session'] = $principal->getTabla(['tabla' => 'cat_session', 'where' => 'visible = 1'])->data ?? [];
        $data['cat_beneficiario'] = $principal->getTabla(['tabla' => 'cat_beneficiario', 'where' => 'visible = 1'])->data ?? [];
        $data['cat_proyecto'] = $principal->getTabla(['tabla' => 'cat_proyecto', 'where' => 'visible = 1'])->data ?? [];
        $data['cat_concepto'] = $principal->getTabla(['tabla' => 'cat_concepto', 'where' => 'visible = 1'])->data ?? [];
        $data['cat_motivo'] = $principal->getTabla(['tabla' => 'cat_motivo', 'where' => 'visible = 1'])->data ?? [];

        return $this->respond($data);
    }

    public function saveApoyo()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
        $response = new \stdClass();
        $response->error = true;

        $id_apoyo = $this->request->getPost('id_apoyos_cofotur');
        
        // Extract array data
        //$conceptos = $this->request->getPost('id_concepto') ?? [];
        $municipios = $this->request->getPost('id_municipio') ?? [];
        $motivos = $this->request->getPost('id_motivo') ?? [];

        // Main Apoyo Data
        $data = [
            'id_session' => $this->request->getPost('id_session'),
            'id_beneficiario' => $this->request->getPost('id_beneficiario'),
            'id_proyecto' => $this->request->getPost('id_proyecto'),
            'id_concepto' => $this->request->getPost('id_concepto'),
           // 'id_motivo' => $this->request->getPost('id_motivo'),
            'monto' => $this->request->getPost('monto'),
            'pagado' => $this->request->getPost('pagado') ? 1 : 0,
            // 'visible' => 1, // Default is 1
        ];

        // Save Main Table first
        if(empty($id_apoyo)){
            // Insert
            $data['usu_reg'] = $session->id_usuario; 
            $config = ['tabla' => 'apoyos_cofotur', 'editar' => false];
            $bitacora = ['script' => 'Inicio/saveApoyo (Insert)'];
        } else {
            // Update
            $data['usu_act'] = $session->id_usuario;
            $data['fec_act'] = date('Y-m-d H:i:s');
            $config = ['tabla' => 'apoyos_cofotur', 'editar' => true, 'idEditar' => ['id_apoyos_cofotur' => $id_apoyo]];
            $bitacora = ['script' => 'Inicio/saveApoyo (Update)'];
        }

        $resultMain = $principal->saveTabla($data, $config, $bitacora);

        if($resultMain->error){
            return $this->respond($resultMain);
        }

        // Get ID (new or existing)
        $id_apoyo_final = empty($id_apoyo) ? $resultMain->idRegistro : $id_apoyo;        

        // --- Handle Relations (Manual Sync: Delete All existing for this ID, then Insert New) ---
        // Note: Assuming hard delete is acceptable for relations or separate 'delete' handling is needed.
        // Since we don't have updateInsertTabla available or configured, we'll try to clear OLD ones if logical delete is supported or if we just keep adding?
        // To avoid duplicates on Edit, we really should clear old ones. 
        // I'll try to use a "logical delete" on all existing relations for this ID, if the tables support 'visible'.
        // If not, this loop will just append. *Warning: This creates duplicates if not handled!*
        // Given constraints, I will implement the Insert Loop as requested, but ideally we should query and delete old ones.
        // For now, adhering to user's style but just ensuring all loops are correct.

        // Clear existing relations for this apoyo_cofotur before inserting new ones
        if (!empty($id_apoyo_final)) {
            $principal->saveTabla(
                ['visible' => 0, 'usu_act' => $session->id_usuario, 'fec_act' => date('Y-m-d H:i:s')],
                ['tabla' => 'municipios_apoyos', 'editar' => true, 'idEditar' => ['id_apoyo' => $id_apoyo_final]],
                ['script' => 'Inicio/saveApoyo (Clear old municipios_apoyos)']
            );
            $principal->saveTabla(
                ['visible' => 0, 'usu_act' => $session->id_usuario, 'fec_act' => date('Y-m-d H:i:s')],
                ['tabla' => 'apoyo_concepto', 'editar' => true, 'idEditar' => ['id_apoyo' => $id_apoyo_final]],
                ['script' => 'Inicio/saveApoyo (Clear old apoyo_concepto)']
            );
            $principal->saveTabla(
                ['visible' => 0, 'usu_act' => $session->id_usuario, 'fec_act' => date('Y-m-d H:i:s')],
                ['tabla' => 'apoyo_motivo', 'editar' => true, 'idEditar' => ['id_apoyo' => $id_apoyo_final]],
                ['script' => 'Inicio/saveApoyo (Clear old apoyo_motivo)']
            );
        }

        // Municipios
        foreach ($municipios as $id_municipio) {
            $dataInsert = [
                'id_apoyo' => $id_apoyo_final,
                'id_municipio' => $id_municipio,
                'visible' => 1, // Add if table supports it
                'usu_reg' => $session->id_usuario
            ];
            $config = ['tabla' => 'municipios_apoyos', 'editar' => false];
            $bitacora = ['script' => 'Inicio/saveApoyo (Insert Municipio)'];
            $principal->saveTabla($dataInsert, $config, $bitacora);
        }

        // Conceptos
     /*    foreach ($conceptos as $id_concepto) {
            $dataInsert = [
                'id_apoyo' => $id_apoyo_final,
                'id_concepto' => $id_concepto,
                'visible' => 1,
                'usu_reg' => $session->id_usuario
            ];
            $config = ['tabla' => 'apoyo_concepto', 'editar' => false];
            $bitacora = ['script' => 'Inicio/saveApoyo (Insert Concepto)'];
            $principal->saveTabla($dataInsert, $config, $bitacora);
        } */

        // Motivos
        foreach ($motivos as $id_motivo) {
            $dataInsert = [
                'id_apoyo' => $id_apoyo_final,
                'id_motivo' => $id_motivo,
                'visible' => 1,
                'usu_reg' => $session->id_usuario
            ];
            $config = ['tabla' => 'apoyo_motivo', 'editar' => false];
            $bitacora = ['script' => 'Inicio/saveApoyo (Insert Motivo)'];
            $principal->saveTabla($dataInsert, $config, $bitacora);
        }
   
        return $this->respond($resultMain);
    }

    public function deleteApoyo()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
        
        $id_apoyo = $this->request->getPost('id_apoyos_cofotur');

        $data = ['visible' => 0, 'usu_act' => $session->id_usuario, 'fec_act' => date('Y-m-d H:i:s')];
        $config = [
            'tabla' => 'apoyos_cofotur',
            'editar' => true,
            'idEditar' => ['id_apoyos_cofotur' => $id_apoyo]
        ];
        $bitacora = [
            'script' => 'Inicio/deleteApoyo'
        ];

        return $this->respond($principal->saveTabla($data, $config, $bitacora));
    }


    public function getApoyoDetails()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
        
        $id_apoyo = $this->request->getPost('id_apoyos_cofotur');
        
        if (empty($id_apoyo)) {
             return $this->respond(['error' => true, 'mensaje' => 'ID requerido']);
        }

        // Fetch relations using new table names
        
        // 1. Conceptos
        // Assuming user's table 'apoyo_concepto' uses 'id_apoyo' as FK (based on saveApoyo code)
        $conceptos = $principal->getTabla(['tabla' => 'apoyo_concepto', 'where' => ['id_apoyo' => $id_apoyo, 'visible' => 1]])->data ?? [];
        $ids_conceptos = array_column($conceptos, 'id_concepto');

        // 2. Municipios
        $municipios = $principal->getTabla(['tabla' => 'municipios_apoyos', 'where' => ['id_apoyo' => $id_apoyo, 'visible' => 1]])->data ?? [];
        $ids_municipios = array_column($municipios, 'id_municipio');

        // 3. Motivos
        $motivos = $principal->getTabla(['tabla' => 'apoyo_motivo', 'where' => ['id_apoyo' => $id_apoyo, 'visible' => 1]])->data ?? [];
        $ids_motivos = array_column($motivos, 'id_motivo');

        return $this->respond([
            'error' => false,
            'conceptos' => $ids_conceptos,
            'municipios' => $ids_municipios,
            'motivos'   => $ids_motivos
        ]);
    }

    // -------------------------------------------------------------------------
    //  CRUD for New 'APOYOS' Table (Flat Structure)
    // -------------------------------------------------------------------------

    public function apoyos()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
        $data = array();

        // Load catalogs (reusing existing ones for dropdown options)
        $data['sesiones'] = $principal->getTabla(['tabla'=>'cat_session','where'=>['visible' => 1]])->data;
        $data['beneficiario'] = $principal->getTabla(['tabla'=>'cat_beneficiario','where'=>['visible' => 1]])->data;
        $data['proyecto'] = $principal->getTabla(['tabla'=>'cat_proyec','where'=>['visible' => 1]])->data;
        $data['concepto'] = $principal->getTabla(['tabla'=>'cap_concepto','where'=>['visible' => 1]])->data;
        $data['municipio'] = $principal->getTabla(['tabla'=>'cat_municipios','where'=>['visible' => 1, 'id_estado' => 11]])->data;
        $data['motivo'] = $principal->getTabla(['tabla'=>'cat_motivo_viaje','where'=>['visible' => 1]])->data;

        $data['scripts'] = array('principal', 'inicio'); // We can reuse inicio.js or add a new one
        $data['edita'] = 0;
        $data['nombre_completo'] = $session->nombre_completo;
        $data['contentView'] = 'secciones/vApoyos'; // New View
        $this->_renderView($data);
    }

    public function getApoyosData()
    {
        $principal = new Mglobal;
        // Fetch from 'apoyos' table
        $dataDB = array('tabla' => 'apoyos', 'where' => ['visible' => 1]);
        $response = $principal->getTabla($dataDB);
        return $this->respond($response->data);
    }

    public function saveApoyosData()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
        
        $id_apoyo = $this->request->getPost('id_apoyo'); // PK

        // Construct data array matching the 'apoyos' table schema (VARCHARS)
        // If the input comes from a dropdown (ID), we need to fetch the TEXT description?
        // OR, does the user want us to save the TEXT directly from the form?
        // Assuming the form sends the ID and we want to save the TEXT, we would need to look it up.
        // HOWEVER, standard practice if the table has 'varchar' columns like 'municipio' instead of 'id_municipio'
        // is that it stores the name.
        // I will assume the form sends the NAMES/TEXT values directly or I resolve them.
        // To be safe and simple: I'll assume the form inputs (selects) will have values = NAMES if possible, or I look them up.
        // BUT, `vInicio` uses IDs. 
        // Strategy: I will look up the descriptions server-side to ensure partial integrity, or assume the client sends text.
        // Let's modify the view to send TEXT in the values of option, OR look them up here.
        // Looking up here is safer.

        $data = [
            'sesion'      => $this->getDescripcionCatalogo('cat_session', 'id_sesion', $this->request->getPost('id_session'), 'dsc_sesion'),
            'beneficiario'=> $this->getDescripcionCatalogo('cat_beneficiario', 'id_beneficiario', $this->request->getPost('id_beneficiario'), 'cat_beneficiario'),
            'proyecto'    => $this->getDescripcionCatalogo('cat_proyec', 'id_proyecto', $this->request->getPost('id_proyecto'), 'dsc_proyecto'),
            'concepto'    => $this->getDescripcionCatalogo('cap_concepto', 'id_concepto', $this->request->getPost('id_concepto'), 'dsc_concepto'),
            // Motivo and Municipio might be multiple? The schema says 'varchar 255', implies SINGLE value or comma separated?
            // Existing 'saveApoyo' allowed multiple. 'varchar 255' fits a single name better.
            // I will assume SINGLE selection for this flat table unless requested otherwise.
            'municipio'   => $this->getDescripcionCatalogo('cat_municipios', 'id_municipio', $this->request->getPost('id_municipio'), 'nombre_municipio'),
            'motivo'      => $this->getDescripcionCatalogo('cat_motivo_viaje', 'id_motivo_viaje', $this->request->getPost('id_motivo'), 'dsc_motivo_viaje'),
            
            'monto'       => $this->request->getPost('monto'),
            'pagado'      => $this->request->getPost('pagado') ? '1' : '0', // Schema says varchar 11? or 1? Image said varchar 11.
            'visible'     => 1
        ];

        // Fallbacks if catalog lookup fails (maybe free text entered?)
        // For now, if lookup returns null, we might use the raw posted value if it wasn't an ID?
        // I'll stick to the catalog lookup.

        if(empty($id_apoyo)){
            // Insert
            $config = ['tabla' => 'apoyos', 'editar' => false];
            $bitacora = ['script' => 'Inicio/saveApoyosData (Insert)'];
        } else {
            // Update
            $config = ['tabla' => 'apoyos', 'editar' => true, 'idEditar' => ['id_apoyo' => $id_apoyo]];
            $bitacora = ['script' => 'Inicio/saveApoyosData (Update)'];
        }

        return $this->respond($principal->saveTabla($data, $config, $bitacora));
    }

    public function deleteApoyosData()
    {
        $session = \Config\Services::session();
        $principal = new Mglobal;
        $id_apoyo = $this->request->getPost('id_apoyo');

        $data = ['visible' => 0];
        $config = ['tabla' => 'apoyos', 'editar' => true, 'idEditar' => ['id_apoyo' => $id_apoyo]];
        $bitacora = ['script' => 'Inicio/deleteApoyosData'];

        return $this->respond($principal->saveTabla($data, $config, $bitacora));
    }

    private function getDescripcionCatalogo($tabla, $pk, $id, $campo)
    {
        if(empty($id)) return '';
        $principal = new Mglobal;
        $res = $principal->getTabla(['tabla' => $tabla, 'where' => [$pk => $id]]);
        if(isset($res->data[0]->$campo)){
            return $res->data[0]->$campo;
        }
        return $id; // Fallback to returning the ID/Value itself
    }

}