<?= $this->extend('templates/layout') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <h2 class="mb-4"><?= lang('App.Nav.map') ?></h2>
    <div class="row mb-3">
        <div class="col-md-4">
            <label class="form-label">Département</label>
            <select id="filter-departement" class="form-select">
                <option value="">Tous</option>
                <option value="Wouri">Wouri</option>
                <option value="Moungo">Moungo</option>
                <option value="Sanaga-Maritime">Sanaga-Maritime</option>
                <option value="Nkam">Nkam</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Type</label>
            <select id="filter-type" class="form-select">
                <option value="">Tous</option>
                <option value="public">Public</option>
                <option value="prive">Privé</option>
                <option value="technique">Technique</option>
                <option value="general">Général</option>
            </select>
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="button" id="btn-apply-filters" class="btn btn-success">Appliquer</button>
        </div>
    </div>
    <div id="map" style="height:80vh; border-radius:0.5rem;"></div>
</div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
(function(){
    var map = L.map('map').setView([4.0511, 9.7672], 10);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    var layerGroup = L.layerGroup().addTo(map);
    function loadMarkers(){
        var dep = document.getElementById('filter-departement').value;
        var type = document.getElementById('filter-type').value;
        var url = '<?= base_url('map/data') ?>';
        if (dep) url += (url.indexOf('?')>=0 ? '&' : '?') + 'departement=' + encodeURIComponent(dep);
        if (type) url += (url.indexOf('?')>=0 ? '&' : '?') + 'type=' + encodeURIComponent(type);
        fetch(url).then(function(r){ return r.json(); }).then(function(markers){
            layerGroup.clearLayers();
            markers.forEach(function(m){
                if (m.latitude && m.longitude){
                    L.marker([parseFloat(m.latitude), parseFloat(m.longitude)]).addTo(layerGroup)
                        .bindPopup('<b>'+m.nom+'</b><br>Type: '+m.type+'<br>Dépt: '+m.departement+'<br>Effectif: '+(m.effectif||'-')+'<br>Contact: '+(m.contact||'-'));
                }
            });
        });
    }
    document.getElementById('btn-apply-filters').onclick = loadMarkers;
    var initial = <?= json_encode($establishments ?? []) ?>;
    if (initial.length) {
        initial.forEach(function(m){
            if (m.latitude && m.longitude){
                L.marker([parseFloat(m.latitude), parseFloat(m.longitude)]).addTo(layerGroup)
                    .bindPopup('<b>'+m.nom+'</b><br>Type: '+m.type+'<br>Dépt: '+m.departement+'<br>Effectif: '+(m.effectif||'-')+'<br>Contact: '+(m.contact||'-'));
            }
        });
    } else { loadMarkers(); }
})();
</script>
<?= $this->endSection() ?>
