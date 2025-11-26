; (function ($) {

    $(function () {

        // ---------- MÁSCARA CPF (global) ----------
        $(document).on('input', '.js-cpf', function () {
            var v = $(this).val().replace(/\D/g, '');

            if (v.length > 11) {
                v = v.substring(0, 11);
            }

            if (v.length >= 10) {
                // 00000000000 -> 000.000.000-00
                v = v.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, '$1.$2.$3-$4');
            } else if (v.length >= 7) {
                // 0000000 -> 000.000.0
                v = v.replace(/(\d{3})(\d{3})(\d{0,3})/, '$1.$2.$3');
            } else if (v.length >= 4) {
                // 0000 -> 000.0
                v = v.replace(/(\d{3})(\d{0,3})/, '$1.$2');
            }

            $(this).val(v);
        });

        // ---------- DATATABLES (global) ----------
        // DataTables global
        $('.js-datatable').each(function () {
            var $table = $(this);
            var columnDefs = [];

            $table.find('thead th').each(function (index) {
                var $th = $(this);
                var colDef = { targets: index };
                var hasRule = false;

                var searchable = $th.data('searchable');
                var orderable = $th.data('orderable');

                if (typeof searchable !== 'undefined') {
                    colDef.searchable = searchable;
                    hasRule = true;
                }

                if (typeof orderable !== 'undefined') {
                    colDef.orderable = orderable;
                    hasRule = true;
                }

                if (hasRule) {
                    columnDefs.push(colDef);
                }
            });

            var dt = $table.DataTable({
                dom:
                    "<'row align-items-center mb-2'" +
                    "<'col-sm-12 col-md-6'l>" +
                    "<'col-sm-12 col-md-6 text-md-right'>" +
                    ">" +
                    "t" +
                    "<'row align-items-center mt-2'" +
                    "<'col-sm-12 col-md-5'i>" +
                    "<'col-sm-12 col-md-7'p>" +
                    ">",
                responsive: true,
                autoWidth: false,
                language: {
                    url: '/vendor/datatables/lang/pt-BR.json'
                },
                columnDefs: columnDefs
            });

            // Integra o input de busca customizado
            var $searchInput = $table
                .closest('.card')
                .find('.js-datatable-search');

            if ($searchInput.length) {
                $searchInput.on('keyup change', function () {
                    dt.search(this.value).draw();
                });
            }
        });






        // ---------- SELECT2 ----------
        if ($.fn.select2) {
            $('.select2').each(function () {
                var $el = $(this);

                var allowClear = $el.data('allow-clear');
                var placeholder = $el.data('placeholder') || '';

                $el.select2({
                    theme: 'bootstrap4',
                    width: '100%',
                    placeholder: placeholder,
                    allowClear: allowClear === true || allowClear === 'true',
                    language: 'pt-BR'
                });
            });
        }

        // ---------- DATERANGEPICKER (datas) ----------
        if (typeof moment === 'undefined' || !$.fn.daterangepicker) {
            return;
        }

        var dateLocale = {
            format: 'DD/MM/YYYY',
            separator: ' - ',
            applyLabel: 'Aplicar',
            cancelLabel: 'Limpar',
            fromLabel: 'De',
            toLabel: 'Até',
            customRangeLabel: 'Personalizado',
            weekLabel: 'S',
            daysOfWeek: ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'],
            monthNames: [
                'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
                'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'
            ],
            firstDay: 0
        };

        // Campos de data simples (singleDatePicker)
        $('.js-date').each(function () {
            var $input = $(this);

            $input.daterangepicker({
                singleDatePicker: true,
                showDropdowns: true,
                autoUpdateInput: false,   // vamos atualizar manualmente
                locale: dateLocale
            });

            // Quando escolher no calendário, escreve no input
            $input.on('apply.daterangepicker', function (ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY'));
            });

            $input.on('cancel.daterangepicker', function () {
                $(this).val('');
            });

            // ---------- MÁSCARA DE DIGITAÇÃO DD/MM/AAAA ----------
            $input.on('input', function () {
                var v = $(this).val().replace(/\D/g, ''); // só dígitos
                if (v.length > 8) {
                    v = v.substring(0, 8);
                }

                if (v.length >= 5) {
                    // ddmmaaaa -> dd/mm/aaaa
                    v = v.replace(/(\d{2})(\d{2})(\d{0,4})/, '$1/$2/$3');
                } else if (v.length >= 3) {
                    // ddm -> dd/m
                    v = v.replace(/(\d{2})(\d{0,2})/, '$1/$2');
                }

                $(this).val(v);
            });
        });

        // Abrir calendário ao clicar no ícone
        $(document).on('click', '.js-date-trigger', function (e) {
            e.preventDefault();
            var targetSelector = $(this).data('target');
            if (targetSelector) {
                $(targetSelector).trigger('click');
            }
        });

        // Range de datas (se usar)
        $('.js-daterange').each(function () {
            var $input = $(this);

            $input.daterangepicker({
                autoUpdateInput: false,
                locale: dateLocale
            });

            $input.on('apply.daterangepicker', function (ev, picker) {
                $(this).val(
                    picker.startDate.format('DD/MM/YYYY') +
                    ' - ' +
                    picker.endDate.format('DD/MM/YYYY')
                );
            });

            $input.on('cancel.daterangepicker', function () {
                $(this).val('');
            });
        });

    });
})(jQuery);
