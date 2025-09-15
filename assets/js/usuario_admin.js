/**
 * JavaScript para la administración de usuarios
 */

document.addEventListener('DOMContentLoaded', function() {
    initUsuarioAdmin();
});

function initUsuarioAdmin() {
    // Inicializar tooltips
    initTooltips();
    
    // Inicializar confirmaciones
    initConfirmaciones();
    
    // Inicializar árbol de permisos
    initArbolPermisos();
    
    // Inicializar búsqueda en tabla
    initBusquedaTabla();
}

/**
 * Inicializar tooltips de Bootstrap
 */
function initTooltips() {
    if (typeof $().tooltip === 'function') {
        $('[data-toggle="tooltip"]').tooltip();
    }
}

/**
 * Inicializar confirmaciones para acciones críticas
 */
function initConfirmaciones() {
    // Confirmación para suspender usuario
    $('.btn-warning[href*="cambiar_estado"]').on('click', function(e) {
        const href = $(this).attr('href');
        const usuario = $(this).closest('tr').find('td:first').text();
        
        if (!confirm(`¿Está seguro que desea suspender al usuario ${usuario}?`)) {
            e.preventDefault();
        }
    });
    
    // Confirmación para habilitar usuario
    $('.btn-success[href*="cambiar_estado"]').on('click', function(e) {
        const href = $(this).attr('href');
        const usuario = $(this).closest('tr').find('td:first').text();
        
        if (!confirm(`¿Está seguro que desea habilitar al usuario ${usuario}?`)) {
            e.preventDefault();
        }
    });
}

/**
 * Inicializar funcionalidad del árbol de permisos
 */
function initArbolPermisos() {
    // Expandir/colapsar sectores
    $('.sector-header').on('click', function() {
        const $sector = $(this).closest('.sector-group');
        $sector.toggleClass('collapsed');
        
        const $icon = $(this).find('.expand-icon');
        $icon.toggleClass('fa-chevron-down fa-chevron-right');
    });
    
    // Seleccionar/deseleccionar todos los roles de un trámite
    $('.tramite-header').on('dblclick', function() {
        const $tramite = $(this).closest('.tramite-group');
        const $checkboxes = $tramite.find('input[type="checkbox"]');
        const allChecked = $checkboxes.length === $checkboxes.filter(':checked').length;
        
        $checkboxes.prop('checked', !allChecked);
        updateContadores();
    });
    
    // Actualizar contadores cuando cambian los checkboxes
    $('input[name="permisos[]"]').on('change', function() {
        updateContadores();
    });
    
    // Inicializar contadores
    updateContadores();
}

/**
 * Actualizar contadores de permisos seleccionados
 */
function updateContadores() {
    $('.sector-group').each(function() {
        const $sector = $(this);
        const totalCheckboxes = $sector.find('input[type="checkbox"]').length;
        const checkedCheckboxes = $sector.find('input[type="checkbox"]:checked').length;
        
        let $contador = $sector.find('.contador-permisos');
        if ($contador.length === 0) {
            $contador = $('<span class="contador-permisos badge badge-secondary ml-2"></span>');
            $sector.find('.sector-header h6').append($contador);
        }
        
        $contador.text(`${checkedCheckboxes}/${totalCheckboxes}`);
        
        if (checkedCheckboxes === 0) {
            $contador.removeClass('badge-success badge-warning').addClass('badge-secondary');
        } else if (checkedCheckboxes === totalCheckboxes) {
            $contador.removeClass('badge-secondary badge-warning').addClass('badge-success');
        } else {
            $contador.removeClass('badge-secondary badge-success').addClass('badge-warning');
        }
    });
}

/**
 * Inicializar búsqueda en tabla de usuarios
 */
function initBusquedaTabla() {
    // Crear campo de búsqueda si no existe
    if ($('#buscar-usuario').length === 0) {
        const $busqueda = $(`
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <input type="text" id="buscar-usuario" class="form-control" 
                               placeholder="Buscar por logon, apellido o nombre...">
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <select id="filtro-estado" class="form-control">
                        <option value="">Todos los estados</option>
                        <option value="activo">Solo activos</option>
                        <option value="inactivo">Solo suspendidos</option>
                    </select>
                </div>
            </div>
        `);
        
        $('.table-responsive').before($busqueda);
    }
    
    // Funcionalidad de búsqueda
    $('#buscar-usuario').on('keyup', function() {
        filtrarTabla();
    });
    
    $('#filtro-estado').on('change', function() {
        filtrarTabla();
    });
}

/**
 * Filtrar tabla de usuarios
 */
function filtrarTabla() {
    const textoBusqueda = $('#buscar-usuario').val().toLowerCase();
    const filtroEstado = $('#filtro-estado').val();
    
    $('tbody tr').each(function() {
        const $fila = $(this);
        const logon = $fila.find('td:eq(0)').text().toLowerCase();
        const apellido = $fila.find('td:eq(1)').text().toLowerCase();
        const nombre = $fila.find('td:eq(2)').text().toLowerCase();
        const esActivo = !$fila.hasClass('table-warning');
        
        let mostrar = true;
        
        // Filtro por texto
        if (textoBusqueda && !logon.includes(textoBusqueda) && 
            !apellido.includes(textoBusqueda) && !nombre.includes(textoBusqueda)) {
            mostrar = false;
        }
        
        // Filtro por estado
        if (filtroEstado === 'activo' && !esActivo) {
            mostrar = false;
        } else if (filtroEstado === 'inactivo' && esActivo) {
            mostrar = false;
        }
        
        $fila.toggle(mostrar);
    });
    
    // Mostrar mensaje si no hay resultados
    actualizarMensajeTabla();
}

/**
 * Actualizar mensaje cuando no hay resultados en la tabla
 */
function actualizarMensajeTabla() {
    const filasVisibles = $('tbody tr:visible').length;
    
    if (filasVisibles === 0) {
        if ($('#mensaje-sin-resultados').length === 0) {
            const $mensaje = $(`
                <tr id="mensaje-sin-resultados">
                    <td colspan="4" class="text-center text-muted py-4">
                        <i class="fas fa-search fa-2x mb-2"></i><br>
                        No se encontraron usuarios que coincidan con los filtros aplicados
                    </td>
                </tr>
            `);
            $('tbody').append($mensaje);
        }
    } else {
        $('#mensaje-sin-resultados').remove();
    }
}

/**
 * Utilidades adicionales
 */
const UsuarioAdminUtils = {
    
    /**
     * Exportar lista de usuarios a CSV
     */
    exportarCSV: function() {
        const filas = [];
        const headers = ['LOGON', 'APELLIDO', 'NOMBRE', 'ESTADO'];
        filas.push(headers.join(','));
        
        $('tbody tr:visible').each(function() {
            const $fila = $(this);
            if ($fila.attr('id') !== 'mensaje-sin-resultados') {
                const logon = $fila.find('td:eq(0)').text();
                const apellido = $fila.find('td:eq(1)').text();
                const nombre = $fila.find('td:eq(2)').text();
                const estado = $fila.hasClass('table-warning') ? 'Suspendido' : 'Activo';
                
                filas.push([logon, apellido, nombre, estado].join(','));
            }
        });
        
        const csvContent = filas.join('\n');
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        
        if (link.download !== undefined) {
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', `usuarios_${new Date().toISOString().split('T')[0]}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }
    },
    
    /**
     * Seleccionar todos los permisos de un sector
     */
    seleccionarTodoSector: function(sectorId) {
        $(`#sector_${sectorId} input[type="checkbox"]`).prop('checked', true);
        updateContadores();
    },
    
    /**
     * Deseleccionar todos los permisos de un sector
     */
    deseleccionarTodoSector: function(sectorId) {
        $(`#sector_${sectorId} input[type="checkbox"]`).prop('checked', false);
        updateContadores();
    }
};

// Exponer funciones globalmente si es necesario
window.UsuarioAdminUtils = UsuarioAdminUtils;