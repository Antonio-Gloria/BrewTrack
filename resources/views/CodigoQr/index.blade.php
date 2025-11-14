@extends('adminlte::page')
@section('css')

<link rel="stylesheet" href="{{ asset('build/assets/app.css') }}">

    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.1.2/css/buttons.dataTables.css">
@endsection

@section('content')

<div class="bg-white py-4">
  <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:max-w-7xl lg:px-8">
    <div class="container">
        @if (session('message'))
            <div id="alerta"
                class="alert alert-success shadow-lg text-center"
                role="alert"
                style="position: fixed; 
                        left: 50%; 
                        transform: translate(-50%, -50%);
                        z-index: 2000; 
                        min-width: 20%; 
                        max-width: 60%;">
                {{ session('message') }}
            </div>
        @endif
        {{-- ALERTA DE ERROR (NUEVO) --}}
        @if (session('error'))
            <div id="alerta-error"
                class="alert alert-danger shadow-lg text-center"
                role="alert"
                style="position: fixed; 
                        left: 50%; 
                        transform: translate(-50%, -50%);
                        z-index: 2000; 
                        min-width: 20%; 
                        max-width: 60%;">
                {{ session('error') }}
            </div>
        @endif


        <div class="row mb-4">
            <h2 class="mb-4">Lista de QR</h2>
            <hr>
            <br>
            <p align="right">
                <a href="{{ route('codigoqrs.create') }}" class="btn btn-success">Crear QR</a>
                
                {{-- ***** BOTÓN AÑADIDO AQUÍ ***** --}}
                <a href="{{ route('codigoqrs.downloadAll') }}" class="btn btn-primary ml-2">
                    <i class="fa fa-download"></i> Descargar Todos
                </a>
                {{-- ******************************** --}}
                
            </p>
            <table id="example" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>Acciones</th>
                        <th>Id</th>
                        <th>URL</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Recomendación</th>
                        <th>Imagen</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
    </div>
    </div>
@endsection

<script>
    setTimeout(function () {
        $('#alerta').fadeOut('slow');
        $('#alerta-error').fadeOut('slow'); // Ocultar alerta de error también
    }, 3000);
</script>

@section('js')
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/dataTables.buttons.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.dataTables.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/3.1.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    
    function modal(parametro) {
        event.preventDefault();

        let url = "{{ route('deleteCodigoQr', ':id') }}";
        url = url.replace(':id', parametro);

        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esto!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, borrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = url;
        }
        });
    }

        var data = @json($CodigoQrs);
        $(document).ready(function() {
            // version de jquery
            console.log($.fn.jquery);

            $('#example').DataTable({
                "data": data,
                "pageLength": 100,
                "order": [
                    [1, "asc"]
                ],
                "language": {
                    "sProcessing": "Procesando...",
                    "sLengthMenu": "Mostrar _MENU_ registros",
                    "sZeroRecords": "No se encontraron resultados",
                    "sEmptyTable": "Ningún dato disponible en esta tabla",
                    "sInfo": "Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros",
                    "sInfoEmpty": "Mostrando registros del 0 al 0 de un total de 0 registros",
                    "sInfoFiltered": "(filtrado de un total de _MAX_ registros)",
                    "sInfoPostFix": "",
                    "sSearch": "Buscar:",
                    "sUrl": "",
                    "sInfoThousands": ",",
                    "sLoadingRecords": "Cargando...",
                    "oPaginate": {
                        "sFirst": "Primero",
                        "sLast": "Último",
                        "sNext": "Siguiente",
                        "sPrevious": "Anterior"
                    },
                    "oAria": {
                        "sSortAscending": ": Activar para ordenar la columna de manera ascendente",
                        "sSortDescending": ": Activar para ordenar la columna de manera descendente"
                    }
                },
                responsive: true,
                dom: '<"col-xs-3"l><"col-xs-5"B><"col-xs-4 mb-4"f>rtip',

                buttons: [
                    {
                        extend: 'copy',
                        exportOptions: {
                            columns: ':visible',
                            orthogonal: 'export'
                        }
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: ':visible',
                            orthogonal: 'export'
                        }
                    },
                    {
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        pageSize: 'LETTER',
                        exportOptions: {
                            columns: ':visible',
                            orthogonal: 'export'
                        }
                    }
                ],

                columnDefs: [
                    {
                        targets: [2,3,4,5],
                        render: function (data, type, row) {
                            if (!data) return '';

                            if (type === 'display') {
                                let maxLength = 10;
                                if (data.length > maxLength) {
                                    let preview = data.substr(0, maxLength) + "...";
                                    return preview + ' <a href="/" onclick="verNotas(\''+ encodeURIComponent(data) +'\')">Más</a>';
                                } else {
                                    return data;
                                }
                            }

                            // Para exportaciones (excel/pdf/copy), devolver el texto completo
                            if (type === 'export') {
                                return data;
                            }

                            return data;
                        }
                    }
                ]

            })
        });

        function verNotas(texto) {
            event.preventDefault(); //Añadido para evitar que el <a> te redirija
            texto = decodeURIComponent(texto);
            Swal.fire({
                title: 'Notas completas',
                html: `<div style="
                            text-align: left; 
                            max-height: 100%; 
                            overflow-y: auto; 
                            overflow-x: hidden; 
                            white-space: pre-wrap; 
                            word-break: break-word;
                            word-wrap: break-word;">
                            ${texto}
                        </div>`,
                width: 600,
                confirmButtonText: 'Cerrar'
            });
        }

        jQuery.extend(jQuery.fn.dataTableExt.oSort, {
            "portugues-pre": function(data) {
                var a = 'a';
                var e = 'e';
                var i = 'i';
                var o = 'o';
                var u = 'u';
                var c = 'c';
                var special_letters = {
                    "Á": a,
                    "á": a,
                    "Ã": a,
                    "ã": a,
                    "À": a,
                    "à": a,
                    "É": e,
                    "é": e,
                    "Ê": e,
                    "ê": e,
                    "Í": i,
                    "í": i,
                    "Î": i,
                    "î": i,
                    "Ó": o,
                    "ó": o,
                    "Õ": o,
                    "õ": o,
                    "Ô": o,
                    "ô": o,
                    "Ú": u,
                    "ú": u,
                    "Ü": u,
                    "ü": u,
                    "ç": c,
                    "Ç": c
                };
                for (var val in special_letters)
                    data = data.split(val).join(special_letters[val]).toLowerCase();
                return data;
            },
            "portugues-asc": function(a, b) {
                return ((a < b) ? -1 : ((a > b) ? 1 : 0));
            },
            "portugues-desc": function(a, b) {
                return ((a < b) ? 1 : ((a > b) ? -1 : 0));
            }
        });
    </script>
@endsection

<style>
    .dt-button {
        margin-right: 0.5rem !important;  
        margin-bottom: 1.2rem !important;  
        border-radius: 0.5rem !important;  
        padding: 0.4rem 0.8rem !important;  
    }

    /* Colores personalizados */
    .dt-button.buttons-copy {
        background-color: #6c757d !important;
        color: white !important;
    }

    .dt-button.buttons-excel {
        background-color: #198754 !important; 
        color: white !important;
    }
    #example_wrapper table {
        margin-bottom: 1rem;  /* espacio debajo de la tabla */
    }
    
    #example_wrapper {
        width: 100%;
        max-width: 1200px;
        margin: 0 auto;
    }

    td {
        max-width: 20vh;  /* Ajusta según tu diseño */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
</style>