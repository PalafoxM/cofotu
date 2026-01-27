var ini = window.ssa || {};

ini.inicio = (function () {
    return {

        abrirVentanaPdf: function (idTurno) {
            var pdfUrl = base_url + "index.php/Inicio/pdfTurno?id_turno=" + idTurno;
            var opcionesVentana = 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=yes, resizable=yes, width=800, height=800';
            window.open(pdfUrl, '_blank', opcionesVentana);
        },
        obtenerNombreMes: function (indiceMes) {
            var meses = [
                "enero", "febrero", "marzo", "abril", "mayo", "junio",
                "julio", "agosto", "septiembre", "octubre", "noviembre", "diciembre"
            ];
            return meses[indiceMes];
        },
        calculaFecha: function (valor, dias) {
            var fechaReferencia = new Date(valor);
            var fechaActual = new Date();
            var diferenciaMilisegundos = fechaActual - fechaReferencia;
            var diferenciaDias = Math.floor(diferenciaMilisegundos / (1000 * 60 * 60 * 24));
            var diasParaVerificar = dias;
            if (diferenciaDias >= diasParaVerificar) {
                return true;
            } else {
                return false;
            }
        },

        formatterAccionesTurno: function (value, row) {
            let accion = "<div class='contenedor'>" +
                "<button type='button' onclick='ini.inicio.abrirVentanaPdf(" + row.id_turno + ")' class='btn btn-secondary' title='Mostrar'><i class='mdi mdi-file-pdf'></i> </button>" +
                "<button type='button'  class='btn btn-warning' title='Modificar' style='margin-left:5px'><i class='mdi mdi-lead-pencil'></i> </button>" +
                "</div>";
            return accion;
        },
        formatterTruncaTexto: function (value, row) {
            if (value === null) return "";
            var maxLength = 30;
            var truncatedValue = value.length > maxLength ? value.substring(0, maxLength) + '...' : value;
            return '<span data-toggle="tooltip" title="' + value + '">' + truncatedValue + '</span>';
        },
        formatteStatusResultadoTurno: function (value, row) {
            if (value === '1') {
                return '<span  title="CON RESULTADO">CON RESULTADO</span>';
            } else if (value === '2') {
                return '<span  title="SIN RESULTADO">SIN RESULTADO</span>';
            } else if (value === '3') {
                return '<span  title="AMBOS">AMBOS</span>';
            } else {
                return '<span  title="SIN RESULTADO">SIN RESULTADO</span>';
            }
        },
        formatteStatus: function (value, row) {
            // TODO lo se es una mala practica hacer esto pero en este caso me es de mucha ayuda I'm sorry
            // opcion 1  
            // if(value ==1){
            //     let clase = ini.inicio.calculaFecha(row.fecha_recepcion, 10) ? '#fa5c7c' : (ini.inicio.calculaFecha(row.fecha_recepcion, 5)) ? '#f9bc0d': '#47d420';
            //     let titulo = ini.inicio.calculaFecha(row.fecha_recepcion, 10) ? 'Vencido' :ini.inicio.calculaFecha(row.fecha_recepcion, 5) ? 'Por vencer':'En proceso';
            //     return `<button type="button" class="btn" style="background:${clase}; color:#1D438A;" data-toggle="tooltip" title="${titulo}">En proceso </button>`;
            // }
            // if(value ==2){
            //     return '<button type="button" class="btn" style="background:#baddfd;color:#1D438A;" data-toggle="tooltip" title="Resuelta">Resuelta</button>';
            // }
            // opcion 2  
            if (value === '1') {
                let opciones = {
                    10: { clase: '#fa5c7c', titulo: 'Vencido' },
                    5: { clase: '#f9bc0d', titulo: 'Por vencer' },
                    default: { clase: '#47d420', titulo: 'En proceso' }
                };
                let key = ini.inicio.calculaFecha(row.fecha_recepcion, 10) ? 10 : ini.inicio.calculaFecha(row.fecha_recepcion, 5) ? 5 : 'default';
                let { clase, titulo } = opciones[key];
                return `<button type="button" class="btn" style="background:${clase}; color:#1D438A;" data-toggle="tooltip" title="${titulo}">${titulo}</button>`;
            }
            if (value === '2') {
                return '<button type="button" class="btn" style="background:#baddfd;color:#1D438A;" data-toggle="tooltip" title="Resuelta">Resuelta</button>';
            }
        },
        formattFechaRecepcion: function (value, row) {

            var fechaOriginalString = value;
            var fechaOriginal = new Date(fechaOriginalString);
            fechaOriginal.setMinutes(fechaOriginal.getTimezoneOffset());
            var dia = fechaOriginal.getDate();
            var mes = ini.inicio.obtenerNombreMes(fechaOriginal.getMonth()); // Sumar 1 al índice del mes
            var año = fechaOriginal.getFullYear();
            var nuevoFormato = dia + " de " + mes + " de " + año;
            return '<strong>' + nuevoFormato + '</strong>';
        },
        formattAcciones: function (value, row) {
            let Botones = "<div class='contenedor'>" +
                "<button type='button' class='btn btn-danger' title='Remover' id='remover' onclick='ini.inicio.deleteUsuario(" + row.id_usuario + ")'><i class='mdi mdi-account-off'></i></button>" +
                "<button type='button' title='Editar' data-bs-toggle='modal' data-bs-target='#staticBackdrop' class='btn btn-warning' onclick='ini.inicio.getUsuario(" + row.id_usuario + ")'><i class='mdi mdi-account-edit'></i></button>" +
                "</div>";
            return Botones;
        },
        getUsuario: function (id) {

            $.ajax({
                type: "POST",
                url: base_url + "index.php/Usuario/getUsuario",
                dataType: "json",
                data: { id_usuario: id },
                success: function (data) {
                    if (data) {
                        console.log(data);

                        $('#staticBackdropLabel').text('Editar Usuario');

                        $('#editar').prop('disabled', true);
                        $('#editar').val('');

                        $('#id_usuario').prop('disabled', false);
                        $('#id_usuario').val(data.id_usuario);
                        $('#usuario').val(data.usuario);
                        $('#contrasenia').val(data.contrasenia);
                        $('#nombre').val(data.nombre);
                        $('#primer_apellido').val(data.primer_apellido);
                        $('#segundo_apellido').val(data.segundo_apellido);
                        $('#sexo').val(data.id_sexo);
                        $('#id_clues').val(data.id_clues).change();
                        $('#correo').val(data.correo);
                        $('#perfil').val(data.id_perfil);

                    } else {
                        Swal.fire("info", "No se encontraron datos del usuario.", "info");
                    }
                },
                error: function () {
                    Swal.fire("info", "No se encontraron datos del usuario.", "info");
                }
            });
        },
        updateUsuario: function () {
            $('#formUsuario').submit(function (event) {
                event.preventDefault();

                var formData = $(this).serialize();
                console.log(formData);

                // var params = new URLSearchParams(formData);
                // var editar = params.get('editar');

                // console.log('Valor de editar:', editar);
                //    if( editar===1 ){

                //    }     
                $.ajax({
                    url: base_url + "index.php/Usuario/UpdateUsuario",
                    type: "post",
                    dataType: "json",
                    data: formData,
                    beforeSend: function () {
                        // element.disabled = true;
                        $('#btnGuardar').prop('disabled', true);
                    },
                    complete: function () {
                        // element.disabled = false;
                        $('#btnGuardar').prop('disabled', false);
                    },
                    success: function (response, textStatus, jqXHR) {
                        if (response.error) {
                            Swal.fire("Atención", response.respuesta, "warning");
                            return false;
                        }
                        Swal.fire("Correcto", "Registro exitoso", "success");
                        window.location.href = `${base_url}index.php/Usuario`;
                    },
                    error: function (jqXHR, textStatus, errorThrown) {
                        console.log("error(s):" + jqXHR);
                    },
                });

            });
        },
        deleteUsuario: function (id) {
            // TODO preguntar si desea borrar o no con un swal 

            Swal.fire({
                title: "Estas Seguro?",
                text: "No podras revertir esto!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Si, Eliminar"
            }).then((result) => {
                if (result.isConfirmed) {

                    console.log(id);
                    $.ajax({
                        url: base_url + "index.php/Usuario/deleteUsuario",
                        type: "post",
                        dataType: "json",
                        data: { 'id_usuario': id },
                        beforeSend: function () {
                            // element.disabled = true;
                            $('#remover').prop('disabled', true);
                        },
                        complete: function () {
                            // element.disabled = false;
                            $('#remover').prop('disabled', false);
                        },
                        success: function (response, textStatus, jqXHR) {
                            if (response.error) {
                                Swal.fire("Atención", response.respuesta, "warning");
                                return false;
                            }
                            Swal.fire("Correcto", "Registro eliminado con exito", "success");
                            window.location.href = `${base_url}index.php/Usuario`;
                        },
                        error: function (jqXHR, textStatus, errorThrown) {
                            console.log("error(s):" + jqXHR);
                        },
                    });

                }
            });




        },
        limpiaModal: function () {
            $('#formUsuario')[0].reset();
            $('#id_clues').val('').change();
            $('#staticBackdropLabel').text('Agregar Usuario');
            $('#id_usuario').prop('disabled', true);
            $('#editar').prop('disabled', false);
            $('#editar').val(1);
            $("#contrasenia").prop("readonly", false);
        },





        formatterPagado: function (value, row) {
            console.log(value);
            return value == 'SI' ? '<span class="badge badge-success" style="background-color: green; color: white;">Pagado</span>' : '<span class="badge badge-warning" style="background-color: orange; color: white;">Pendiente</span>';
        },
        formatterAcciones: function (value, row) {
            return `
                <div class="contenedor">
                    <button type="button" class="btn btn-warning btn-sm" title="Editar" onclick='ini.inicio.editApoyo(${JSON.stringify(row)})'>
                        <i class="fa fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" title="Eliminar" onclick="ini.inicio.deleteApoyo(${row.id_apoyos_cofotur})">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            `;
        },
        openModal: function () {
            $('#formApoyo')[0].reset();
            // Reset Select2 fields
            $('.select2').val(null).trigger('change');

            $('#id_apoyos_cofotur').val('');
            $('#modalApoyoLabel').text('Registro de Apoyo');
            // Catalogs are loaded via PHP, no need to reload via AJAX
            $('#modalApoyo').modal('show');
        },
        editApoyo: function (row) {
            if (typeof row === 'string') {
                row = JSON.parse(row);
            }
            console.log(row);
            $('#formApoyo')[0].reset();
            $('.select2').val(null).trigger('change'); // Clear before setting

            $('#id_apoyos_cofotur').val(row.id_apoyos_cofotur);
            $('#monto').val(row.monto);
            $('#pagado').prop('checked', row.pagado == 1);

            $('#modalApoyoLabel').text('Editar Apoyo');

            // Set simple values (trigger change for select2)
            $('#id_session').val(row.id_session).trigger('change');
            $('#id_beneficiario').val(row.id_beneficiario).trigger('change');
            $('#id_proyecto').val(row.id_proyecto).trigger('change');
            $('#id_concepto').val(row.id_concepto).trigger('change');

            // ... (rest of AJAX fetching logic remains)
            // Motivo is now multi-select, fetched below. 

            // Fetch Relations (Conceptos & Municipios & Motivos)
            $.ajax({
                url: base_url + "index.php/Inicio/getApoyoDetails",
                type: "POST",
                data: { id_apoyos_cofotur: row.id_apoyos_cofotur },
                dataType: "json",
                success: function (response) {
                    if (!response.error) {
                        /* $('#id_concepto').val(response.conceptos).trigger('change'); */
                        $('#id_municipio').val(response.municipios).trigger('change');
                        $('#id_motivo').val(response.motivos).trigger('change');
                    } else {
                        console.error('Error fetching details:', response.mensaje);
                    }
                },
                error: function () {
                    console.error('Connection error fetching details');
                }
            });

            $('#modalApoyo').modal('show');
        },
        saveApoyo: function () {
            // Bind this in document ready or call explicitly? 
            // I'll bind the form submit in the View script section or here if I add an init.
            // But since I can't easily add to document ready without changing layout, I'll add an onsubmit to the form tag or bind it here if called.
            // Let's assume I added <form onsubmit="ini.inicio.submitApoyo(event)"> in view? No, I didn't.
            // I'll add the submit handler logic here and bind it in the 'openModal' or similar, OR simpler:
            // Just add `onsubmit="ini.inicio.submitForm(event)"` to the form in vInicio.php? 
            // Or use jQuery to bind.
        },
        submitForm: function (e) {
            e.preventDefault();
            let formData = $('#formApoyo').serialize();

            $.ajax({
                url: base_url + "index.php/Inicio/saveApoyo",
                type: "POST",
                data: formData,
                dataType: "json",
                success: function (response) {
                    if (!response.error) {
                        Swal.fire("Éxito", "Registro guardado correctamente", "success");
                        $('#modalApoyo').modal('hide');
                        $('#formApoyo')[0].reset();
                        $('.select2').val(null).trigger('change');
                        $('#table').bootstrapTable('refresh');
                    } else {
                        Swal.fire("Error", "No se pudo guardar el registro", "error");
                    }
                },
                error: function () {
                    Swal.fire("Error", "Error al procesar la solicitud", "error");
                }
            });
        },
        deleteApoyo: function (id) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "No podrás revertir esto",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminarlo'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: base_url + "index.php/Inicio/deleteApoyo",
                        type: "POST",
                        data: { id_apoyos_cofotur: id }, // Use correct param name
                        dataType: "json",
                        success: function (response) {
                            if (!response.error) {
                                Swal.fire('Eliminado!', 'El registro ha sido eliminado.', 'success');
                                $('#table').bootstrapTable('refresh');
                            } else {
                                Swal.fire('Error!', 'No se pudo eliminar el registro.', 'error');
                            }
                        },
                        error: function () {
                            Swal.fire('Error!', 'Error de conexión.', 'error');
                        }
                    });
                }
            });
        }
    };
})();

// -------------------------------------------------------------------------
//  New Module for 'APOYOS' (Flat Table)
// -------------------------------------------------------------------------
ini.apoyos = {
    openModal: function () {
        $('#formApoyos')[0].reset();
        $('.select2').val(null).trigger('change');
        $('#id_apoyo').val('');
        $('#modalApoyosLabel').text('Registro de Apoyo');
        $('#modalApoyos').modal('show');
    },
    submitForm: function (e) {
        e.preventDefault();
        let formData = $('#formApoyos').serialize();

        $.ajax({
            url: base_url + "index.php/Inicio/saveApoyosData",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function (response) {
                if (!response.error) {
                    Swal.fire("Éxito", "Registro guardado correctamente", "success");
                    $('#modalApoyos').modal('hide');
                    $('#formApoyos')[0].reset();
                    $('.select2').val(null).trigger('change');
                    $('#tableApoyos').bootstrapTable('refresh');
                } else {
                    Swal.fire("Error", "No se pudo guardar el registro", "error");
                }
            },
            error: function () {
                Swal.fire("Error", "Error al procesar la solicitud", "error");
            }
        });
    },
    formatterPagado: function (value, row) {
        // Value is '1' or '0' (varchar)
        return value == '1' ? '<span class="badge badge-success" style="background-color: green; color: white;">Pagado</span>' : '<span class="badge badge-warning" style="background-color: orange; color: white;">Pendiente</span>';
    },
    formatterAcciones: function (value, row) {
        // Escape the row object safely for the onclick
        let rowString = JSON.stringify(row).replace(/"/g, '&quot;');
        return `
                <div class="contenedor">
                    <button type="button" class="btn btn-warning btn-sm" title="Editar" onclick='ini.apoyos.editApoyo(${rowString})'>
                        <i class="fa fa-edit"></i>
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" title="Eliminar" onclick="ini.apoyos.deleteApoyo(${row.id_apoyo})">
                        <i class="fa fa-trash"></i>
                    </button>
                </div>
            `;
    },
    editApoyo: function (row) {
        console.log(row);
        $('#formApoyos')[0].reset();
        $('.select2').val(null).trigger('change');

        $('#id_apoyo').val(row.id_apoyo);
        $('#monto').val(row.monto);
        $('#pagado').prop('checked', row.pagado == '1');
        $('#modalApoyosLabel').text('Editar Apoyo');

        // --- Match Text to Select Options ---
        // Helper function to set select by text
        function setSelectByText(selectId, text) {
            if (!text) return;
            let found = false;
            // Attempt exact match
            $(selectId + " option").each(function () {
                if ($(this).text().trim() === text.trim()) {
                    $(selectId).val($(this).val()).trigger('change');
                    found = true;
                    return false; // break
                }
            });
            if (!found) console.warn("Could not match text '" + text + "' in " + selectId);
        }

        setSelectByText('#id_session', row.sesion);
        setSelectByText('#id_beneficiario', row.beneficiario);
        setSelectByText('#id_proyecto', row.proyecto);
        setSelectByText('#id_concepto', row.concepto);
        setSelectByText('#id_municipio', row.municipio);
        setSelectByText('#id_motivo', row.motivo);

        $('#modalApoyos').modal('show');
    },
    deleteApoyo: function (id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás revertir esto",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminarlo'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: base_url + "index.php/Inicio/deleteApoyosData",
                    type: "POST",
                    data: { id_apoyo: id },
                    dataType: "json",
                    success: function (response) {
                        if (!response.error) {
                            Swal.fire('Eliminado!', 'El registro ha sido eliminado.', 'success');
                            $('#tableApoyos').bootstrapTable('refresh');
                        } else {
                            Swal.fire('Error!', 'No se pudo eliminar el registro.', 'error');
                        }
                    },
                    error: function () {
                        Swal.fire('Error!', 'Error de conexión.', 'error');
                    }
                });
            }
        });
    }
};



// So I should insert my keys into the object literal being returned.

// RE-READING my replacement:
// My replacement starts with `};` which closes the `return { ... };`.
// Then I define `ini.apoyos = ...`.
// This puts `ini.apoyos` OUTSIDE the `ini.inicio` closure?
// `ini.inicio` is the RESULT of the IIFE.
// So `ini.inicio` will be the object from the first part.
// And `ini.apoyos` will be a global (or attached to `ini`) separately?
// Code check:
// `var ini = window.ssa || {};`
// `ini.inicio = (function () { return { ... }; })();`
// If I put `ini.apoyos = { ... }` AFTER the closure of `ini.inicio`, it works perfectly as a sibling.
// BUT my current replacement is *Targeting* the end of the file.
// The file ends with:
// `    }` (end of return object)
// `})();` (end of IIFE)

// If I replace `})();` with my code?
// My replacement uses `ini.apoyos = ...`. This works if `ini` is available in scope.
// `ini` is global (defined at top).
// So yes, I can define `ini.apoyos` after the IIFE.

// HOWEVER, the ReplaceFile content I prepared starts with `};` and then `ini.apoyos = ...`.
// This implies I am breaking out of the `return` statement but handled the IIFE closing?
// Wait, the original file is:
// ... methods ...
//     }  <-- Close of return object
// })(); <-- Close of IIFE

// My replacement content starts with `    };`.
// This looks like I'm trying to append to the return object?
// No, `ini.apoyos` is defined as a separate property on `ini`.
// So the structure will be:
// ini.inicio = (function() { return { ... }; })();
// ini.apoyos = { ... };

// Implementation Detail:
// I need to make sure I match the context correctly.
// I want to replace the LAST few lines.
// File Content:
// 374:         }
// 375:     }
// 376: })();

// Line 375 is `    }` (closing the returned object).
// Line 376 is `})();` (closing the function and invocation).

// My Replacement needs to:
// 1. Close the `ini.inicio` object and IIFE.
// 2. Define `ini.apoyos`.

// So replacement matches `    }` and `})();`?
// Actually, I can just append `ini.apoyos = ...` at the end of the file?
// No, `replace_file_content` replaces a block.

// Let's replace:
// Target:
//     }
// })();

// With:
//     }
// })();
// ini.apoyos = { ... };

// That is the safe way.
