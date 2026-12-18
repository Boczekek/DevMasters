$(function () {
    $('form').on('submit', function (event) {
        if ($(this).find('.danger').length) {
            const account = this.elements.op.value === 'deleteuser';
            if (!confirm(account ? 'Usunąć konto wraz z wpisami i rozmowami? To nieodwracalne.' : 'Usunąć wpis?')) {
                event.preventDefault();
            }
        }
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
    bottom();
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
                if (nearBottom) bottom();
            }
            markRead();
        }).always(() => setTimeout(refresh,4000));
    }
    setTimeout(refresh,4000);
    form.find('textarea').on('keydown', function (event) {
        if (event.key === 'Enter' && !event.shiftKey && !event.originalEvent.isComposing) {
            event.preventDefault();
            form[0].requestSubmit();
        }
    });
});
