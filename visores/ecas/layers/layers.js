var wms_layers = [];


        var lyr_GoogleHybrid_0 = new ol.layer.Tile({
            'title': 'Google Hybrid',
            'opacity': 1.000000,
            
            
            source: new ol.source.XYZ({
            attributions: ' &middot; <a href="https://www.google.at/permissions/geoguidelines/attr-guide.html">Map data ©2015 Google</a>',
                url: 'https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}'
            })
        });

        var lyr_Mapa_Base_1 = new ol.layer.Tile({
            'title': 'Mapa_Base',
            'opacity': 1.000000,
            
            
            source: new ol.source.XYZ({
            attributions: ' ',
                url: 'https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}&zmax=19&zmin=0'
            })
        });
var format_Mapa_ECOS_AT_2 = new ol.format.GeoJSON();
var features_Mapa_ECOS_AT_2 = format_Mapa_ECOS_AT_2.readFeatures(json_Mapa_ECOS_AT_2, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:3857'});
var jsonSource_Mapa_ECOS_AT_2 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_Mapa_ECOS_AT_2.addFeatures(features_Mapa_ECOS_AT_2);
var lyr_Mapa_ECOS_AT_2 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_Mapa_ECOS_AT_2, 
                style: style_Mapa_ECOS_AT_2,
                popuplayertitle: 'Mapa_ECOS_AT',
                interactive: true,
                title: '<img src="styles/legend/Mapa_ECOS_AT_2.png" /> Mapa_ECOS_AT'
            });

lyr_GoogleHybrid_0.setVisible(true);lyr_Mapa_Base_1.setVisible(true);lyr_Mapa_ECOS_AT_2.setVisible(true);
var layersList = [lyr_GoogleHybrid_0,lyr_Mapa_Base_1,lyr_Mapa_ECOS_AT_2];
lyr_Mapa_ECOS_AT_2.set('fieldAliases', {'fid': 'fid', 'DPTO_CNMBR': 'DPTO_CNMBR', 'PA': 'PA', 'MA': 'MA', 'Benef': 'Benef', 'ECOS': 'ECOS', 'Visitas': 'Visitas', });
lyr_Mapa_ECOS_AT_2.set('fieldImages', {'fid': 'TextEdit', 'DPTO_CNMBR': 'TextEdit', 'PA': 'TextEdit', 'MA': 'TextEdit', 'Benef': 'TextEdit', 'ECOS': 'TextEdit', 'Visitas': 'TextEdit', });
lyr_Mapa_ECOS_AT_2.set('fieldLabels', {'fid': 'no label', 'DPTO_CNMBR': 'no label', 'PA': 'no label', 'MA': 'no label', 'Benef': 'no label', 'ECOS': 'no label', 'Visitas': 'no label', });
lyr_Mapa_ECOS_AT_2.on('precompose', function(evt) {
    evt.context.globalCompositeOperation = 'normal';
});