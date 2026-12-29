$(function () {
    $('#toggle-password').on('click', function () {
        const input = $('#password');
        const show = input.attr('type') === 'password';
        input.attr('type', show ? 'text' : 'password');
        $(this).attr('aria-label', show ? 'Ukryj hasło' : 'Pokaż hasło').toggleClass('visible', show);
    });
    $('form').on('submit', function (event) {
        if ($(this).find('.danger').length) {
            const account = this.elements.op.value === 'deleteuser';
            if (!confirm(account ? 'Usunąć konto, posty, komentarze, rozmowy, pliki i pozostałą aktywność? Tej operacji nie można cofnąć.' : 'Usunąć wpis?')) {
                event.preventDefault();
            }
        }
    });
    $('.pick input').on('change', function () {
        const list = $(this).closest('.extras').find('.selection').empty();
        const files = Array.from(this.files);
        const invalid = files.length > 3 || files.some(file => !file.size || file.size > 2097152);
        this.setCustomValidity(invalid ? 'Wybierz do 3 niepustych plików po maksymalnie 2 MB.' : '');
        files.forEach(file => $('<span>').text(file.name).appendTo(list));
        if (files.length) {
            $('<button type="button">').text('Wyczyść').on('click', () => {
                $(this).val('').trigger('change').focus();
            }).appendTo(list);
        }
        if (invalid) this.reportValidity();
    });
    $(document).on('click', '.copy', async function () {
        const code = $(this).closest('.codebox').find('code')[0];
        try {
            await navigator.clipboard.writeText(code.textContent);
            this.textContent = 'Skopiowano';
        } catch {
            const range = document.createRange();
            range.selectNodeContents(code);
            window.getSelection().removeAllRanges();
            window.getSelection().addRange(range);
            this.textContent = 'Zaznaczono · Ctrl+C';
        }
        setTimeout(() => this.textContent = 'Kopiuj', 2000);
    });
    function openThread() {
        if (/^#thread\d+$/.test(location.hash)) $(location.hash).prop('open', true);
    }
    openThread();
    $(window).on('hashchange', openThread);
    $('a[href^="#thread"]').on('click', function () {
        $(this.hash).prop('open', true);
    });
    const panel = $('#conversation');
    if (!panel.length) return;
    const bottom = () => panel.scrollTop(panel[0].scrollHeight);
    function showLatest() {
        bottom();
        // Obrazy w rozmowie mogą zmienić wysokość historii po odczytaniu pliku.
        panel.find('img').each(function () {
            if (this.complete) return;
            const start = panel[0].scrollTop;
            $(this).one('load', function () {
                if (panel[0].scrollTop >= start - 10) bottom();
            });
        });
    }
    showLatest();
    const form = $('#send');
    if (!form.length) return;
    const id = form.find('[name=id]').val();
    const url = '?p=chat&id=' + id;
    let read = 0;
    function markRead() {
        const last = Number(panel.find('[data-mid]').last().attr('data-mid'));
        if (!last || read >= last || document.hidden) return;
        $.post(url, {op:'read', id, last, token: form.find('[name=token]').val()})
            .done(function (_, status, xhr) {
                if (xhr.status === 204) read = last;
            });
    }
    markRead();
    function refresh() {
        if (document.hidden) return setTimeout(refresh, 4000);
        $.get(url + '&fragment=1').done(function (html, status, xhr) {
            if (html.includes('<!doctype')) return location.reload();
            $('#badge').text(Number(xhr.getResponseHeader('X-Unread')) || '');
            const el = panel[0];
            const nearBottom = el.scrollHeight - el.scrollTop - el.clientHeight < 60;
            const next = $('<div>').html(html);
            if (next.find('[data-mid]').last().attr('data-mid') !== panel.find('[data-mid]').last().attr('data-mid')) {
                panel.html(html);
                if (nearBottom) showLatest();
            }
            markRead();
        }).always(() => setTimeout(refresh,4000));
    }
    setTimeout(refresh,4000);
    form.find('textarea[name=body]').on('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey && !event.originalEvent.isComposing) {
            event.preventDefault();
            form[0].requestSubmit();
        }
    });
});
