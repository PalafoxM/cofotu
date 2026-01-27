<?php $session = \Config\Services::session(); ?>
<style>
      .contenedor {
            display: grid;
            grid-auto-flow: column;
            gap: 10px; /* Espacio entre los botones */
        }
        .boton {
            padding: 1px 1px;
            background-color: #4CAF50;
            color: white;
            text-align: center;
            border-radius: 50px;
        }
</style>
<body>

    <h1 style="color:black">Bienvenid<?= $session->id_sexo ==1?'o':'a' ?> <?php echo $nombre_completo; ?></h1> 
    <h4>Apoyos (Nuevo)</h4> 
    
    <div id="toolbar">
        <button id="btnAgregar" class="btn btn-primary" onclick="ini.apoyos.openModal()">
            <i class="fa fa-plus"></i> Agregar Apoyo
        </button>
    </div>

    <table
        id="tableApoyos"
        data-locale="es-MX"
        data-toolbar="#toolbar"
        data-toggle="table"
        data-search="true"
        data-search-highlight="true"
        data-pagination="true"
        data-page-list="[10, 25, 50, 100, all]"
        data-sortable="true"
        data-show-refresh="true"
        data-header-style="headerStyle"
        data-url="<?=base_url("/index.php/Inicio/getApoyosData")?>">
        <thead>
            <tr>
                <th data-field="id_apoyo" data-sortable="true" class="text-center">ID</th>
                <th data-field="sesion" data-sortable="true">SESIÓN</th>
                <th data-field="beneficiario" data-sortable="true">BENEFICIARIO</th>
                <th data-field="proyecto" data-sortable="true">PROYECTO</th>
                <th data-field="concepto" data-sortable="true">CONCEPTO</th>
                <th data-field="municipio" data-sortable="true">MUNICIPIO</th>
                <th data-field="motivo" data-sortable="true">MOTIVO</th>
                <th data-field="monto" data-sortable="true">MONTO</th>
                <th data-field="pagado" data-sortable="true" data-formatter="ini.inicio.formatterPagado">PAGADO</th>
                <th data-field="id_apoyo" data-formatter="ini.inicio.formatterAcciones" class="text-center">ACCIONES</th>
            </tr>
        </thead>
    </table>  

    <!-- Modal -->
    <div class="modal fade" id="modalApoyos" tabindex="-1" role="dialog" aria-labelledby="modalApoyosLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="modalApoyosLabel">Registro de Apoyo</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <form id="formApoyos" onsubmit="ini.apoyos.submitForm(event)">
          <div class="modal-body">
              <input type="hidden" id="id_apoyo" name="id_apoyo">
              
              <div class="row">
                  <div class="col-md-6 form-group">
                      <label>Sesión</label>
                      <select class="form-control" id="id_session" name="id_session" required>
                        <?php foreach ($sesiones as $sesion): ?>
                            <option value="<?= $sesion->id_sesion ?>"><?= $sesion->dsc_sesion ?></option>
                        <?php endforeach ?>
                      </select>
                  </div>
                  <div class="col-md-6 form-group">
                      <label>Beneficiario</label>
                      <select class="form-control" id="id_beneficiario" name="id_beneficiario" required>    
                        <?php foreach ($beneficiario as $b): ?>
                            <option value="<?= $b->id_beneficiario ?>"><?= $b->cat_beneficiario ?></option>
                        <?php endforeach ?>
                      </select>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-6 form-group">
                      <label>Proyecto</label>
                      <select class="form-control" id="id_proyecto" name="id_proyecto" required>    
                        <?php foreach ($proyecto as $p): ?>
                            <option value="<?= $p->id_proyecto ?>"><?= $p->dsc_proyecto ?></option>
                        <?php endforeach ?>
                      </select>
                  </div>
                  <div class="col-md-6 form-group">
                      <label>Concepto</label>
                      <select class="form-control select2" id="id_concepto" name="id_concepto" required>    
                        <?php foreach ($concepto as $c): ?>
                            <option value="<?= $c->id_concepto ?>"><?= $c->dsc_concepto ?></option>
                        <?php endforeach ?>
                      </select>
                  </div>
              </div>

              <div class="row">
                  <div class="col-md-12 form-group">
                      <label>Motivo</label>
                      <!-- Changed to single select for flat table -->
                      <select class="form-control select2" id="id_motivo" name="id_motivo" required>    
                        <?php foreach ($motivo as $m): ?>
                            <option value="<?= $m->id_motivo_viaje ?>"><?= $m->dsc_motivo_viaje ?></option>
                        <?php endforeach ?>
                      </select>
                  </div>
              </div>
              <div class="row">
                  <div class="col-md-12 form-group">
                      <label>Municipio</label>
                      <!-- Changed to single select for flat table -->
                      <select class="form-control select2" id="id_municipio" name="id_municipio" required>    
                        <?php foreach ($municipio as $m): ?>
                            <option value="<?= $m->id_municipio ?>"><?= $m->nombre_municipio ?></option>
                        <?php endforeach ?>
                      </select>
                  </div>
              </div>
              
              <div class="row">
                  <div class="col-md-6 form-group">
                      <label>Monto</label>
                      <input type="number" step="0.01" class="form-control" id="monto" name="monto" required>
                  </div>
                  <div class="col-md-6 form-group">
                      <label>Pagado</label>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="pagado" name="pagado" value="1">
                        <label class="form-check-label" for="pagado">
                            Marcar como pagado
                        </label>
                      </div>
                  </div>
              </div>

          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
            <button type="submit" class="btn btn-primary">Guardar</button>
          </div>
          </form>
        </div>
      </div>
    </div>

<link href="<?php echo (base_url('/assets/bootstrap-table-master/dist_/bootstrap-table.min.css'));?>" rel="stylesheet">
<script src="<?php echo base_url('/assets/bootstrap-table-master/dist_/bootstrap-table.min.js');?>"></script>
<script src="<?php echo base_url('/assets/bootstrap-table-master/dist_/tableExport.min.js');?>"></script>
<script src="<?php echo base_url('/assets/bootstrap-table-master/dist_/bootstrap-table-locale-all.min.js');?>"></script>
<script src="<?php echo base_url('/assets/bootstrap-table-master/dist_/extensions/export/bootstrap-table-export.min.js');?>"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            dropdownParent: $('#modalApoyos')
        });
    });
    
    function headerStyle() {
        return {
            css: {
                background: '#000099',
                color: '#FFFFFF'
            }
        };
    }
</script>
