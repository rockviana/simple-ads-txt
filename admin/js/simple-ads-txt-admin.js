(function($) {
    'use strict';

    $(document).ready(function() {
        // Exportar ads.txt
        $('#export-ads-txt').on('click', function(e) {
            e.preventDefault();
            
            const content = $('#ads-txt-content').val();
            const blob = new Blob([content], { type: 'text/plain' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            
            a.style.display = 'none';
            a.href = url;
            a.download = 'ads.txt';
            
            document.body.appendChild(a);
            a.click();
            
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
        });

        // Importar ads.txt
        $('#import-ads-txt').on('click', function(e) {
            e.preventDefault();
            $('#import-file').click();
        });

        $('#import-file').on('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                $('#ads-txt-content').val(e.target.result);
            };
            reader.readAsText(file);
        });

        // Validação em tempo real
        let timeoutId;
        $('#ads-txt-content').on('input', function() {
            clearTimeout(timeoutId);
            timeoutId = setTimeout(validateContent, 500);
        });

        function validateContent() {
            const content = $('#ads-txt-content').val();
            const lines = content.split('\n');
            let hasError = false;

            lines.forEach((line, index) => {
                line = line.trim();
                if (line && !line.startsWith('#')) {
                    const parts = line.split(',').map(part => part.trim());
                    if (parts.length < 3) {
                        console.warn(`Linha ${index + 1}: Formato inválido. Esperado: domain.com, publisher-id, relationship[, certification-id]`);
                        hasError = true;
                    }
                }
            });

            if (hasError) {
                $('#ads-txt-content').addClass('has-error');
            } else {
                $('#ads-txt-content').removeClass('has-error');
            }
        }
    });
})(jQuery);
