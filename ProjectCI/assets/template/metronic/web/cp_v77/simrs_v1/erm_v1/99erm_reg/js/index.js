$(document).ready(function () {
    const routes = [
        '99_catatan_poliklinik',
        '85_surat_keterangan_perserta',
        '84_surat_pernyataan_bebas_alergi_obat',
        '11_resume_medis',
        '83_surat_permintaan_ruangan_rawat',
        '88_surat_rujukan_keluar',
        '89_persetujuan_penolakan_tindakan',
        '444_erm_dnr',
        '94_gula_darah',
        '93_observasi'
    ];

    const requests = routes.map((route, index) => {
        return $.ajax({
            url: `${base_url}${route}`,
        }).then(data => ({
            id: index + 1,
            html: data,
            route: route
        }));
    });

    $.when(...requests).done((...responses) => {
        $('#singlepanel, #multipanel').empty();

        const htmls = responses.sort((a, b) => a.id - b.id);
        htmls.forEach(data => {
            if($(data.html).find('.multipanel').length > 0){
                $('#multipanel').append(data.html);
            }else{
                $('#singlepanel').append(data.html);
            }
            newPanel(data.route);
        });

        formCustomization();    

        pluginInit();

        eventsHandler();
    })
})