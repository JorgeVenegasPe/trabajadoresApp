
<!DOCTYPE html>
<html lang="es">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Trabajadores</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

<div class="container mt-5">
    <div class="d-flex justify-content-between mb-3">
        <h2>Trabajadores</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrear">+ Registrar</button>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nombre</th>
                <th>Cargo</th>
                <th>Proyecto</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody id="tabla"></tbody>
    </table>
</div>

<!-- MODAL -->
<div class="modal fade" id="modalCrear" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Registrar Trabajador</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <form id="formCrear">
          <div class="mb-3">
            <label>Nombre</label>
            <input type="text" id="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Cargo</label>
            <input type="text" id="position" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Proyecto</label>
            <select id="project_id" class="form-control"></select>
          </div>

          <button type="submit" class="btn btn-success">Guardar</button>
        </form>
      </div>

    </div>
  </div>
</div>

<div class="modal fade" id="modalVer">
  <div class="modal-dialog">
    <div class="modal-content p-3">
        <h5>Detalle Trabajador</h5>
        <p><b>Nombre:</b> <span id="ver_nombre"></span></p>
        <p><b>Cargo:</b> <span id="ver_cargo"></span></p>
        <p><b>Proyecto:</b> <span id="ver_proyecto"></span></p>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function cargarTabla(){
    $.get('/api/trabajadores', function(data){

        let html = '';

        data.forEach(emp => {
            let proyecto = emp.contracts.length > 0 
                ? emp.contracts[0].project.name 
                : 'Sin proyecto';

            html += `
            <tr>
                <td>${emp.name}</td>
                <td>${emp.position}</td>
                <td>${proyecto}</td>
                <td>
                    <button onclick='verMas(${JSON.stringify(emp)})' class="btn btn-info btn-sm">Ver más</button>
                    <button onclick='editar(${JSON.stringify(emp)})' class="btn btn-warning btn-sm">Actualizar</button>
                    <button onclick="eliminar(${emp.id})" class="btn btn-danger btn-sm">Eliminar</button>
                </td>
            </tr>`;
        });

        $('#tabla').html(html);
    });
}

function cargarProyectos() {
    $.get('/api/proyectos', function(data){
        let options = '';
        data.forEach(p => {
            options += `<option value="${p.id}">${p.name}</option>`;
        });
        $('#project_id').html(options);
    });
}

$('#formCrear').submit(function(e){
    e.preventDefault();

    if(!$('#name').val() || !$('#position').val()){
        alert('Todos los campos son obligatorios');
        return;
    }

    let id = window.idEditar;

    let url = id 
        ? `/api/trabajadores/${id}` 
        : '/api/trabajadores';
    let method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: {
            name: $('#name').val(),
            position: $('#position').val(),
            project_id: $('#project_id').val(),
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res){
            cargarTabla();
            $('#formCrear')[0].reset();
            window.idEditar = null;

            let modal = bootstrap.Modal.getInstance(document.getElementById('modalCrear'));
            modal.hide();
        }
    });
});
function eliminar(id){
    if(!confirm('¿Eliminar trabajador?')) return;

    $.ajax({
        url: `/api/trabajadores/${id}`,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(){
            cargarTabla();
        }
    });
}

function editar(emp){
    document.getElementById('name').value = emp.name;
    document.getElementById('position').value = emp.position;

    window.idEditar = emp.id;

    document.querySelector('.modal-title').innerText = 'Editar Trabajador';

    new bootstrap.Modal(document.getElementById('modalCrear')).show();
}


function verMas(emp){
    document.getElementById('ver_nombre').innerText = emp.name;
    document.getElementById('ver_cargo').innerText = emp.position;

    let proyecto = emp.contracts.length > 0 
        ? emp.contracts.map(c => c.project.name).join(', ')
        : 'Sin proyecto';

    document.getElementById('ver_proyecto').innerText = proyecto;

    new bootstrap.Modal(document.getElementById('modalVer')).show();
}

cargarTabla();
cargarProyectos();
</script>

</body>
</html>