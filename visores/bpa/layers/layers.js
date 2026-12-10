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
var format_Mapa_BPA_2 = new ol.format.GeoJSON();
var features_Mapa_BPA_2 = format_Mapa_BPA_2.readFeatures(json_Mapa_BPA_2, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:3857'});
var jsonSource_Mapa_BPA_2 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_Mapa_BPA_2.addFeatures(features_Mapa_BPA_2);
var lyr_Mapa_BPA_2 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_Mapa_BPA_2, 
                style: style_Mapa_BPA_2,
                popuplayertitle: 'Mapa_BPA',
                interactive: true,
                title: '<img src="styles/legend/Mapa_BPA_2.png" /> Mapa_BPA'
            });

lyr_GoogleHybrid_0.setVisible(true);lyr_Mapa_Base_1.setVisible(true);lyr_Mapa_BPA_2.setVisible(true);
var layersList = [lyr_GoogleHybrid_0,lyr_Mapa_Base_1,lyr_Mapa_BPA_2];
lyr_Mapa_BPA_2.set('fieldAliases', {'fid': 'fid', 'DPTO_CNMBR': 'DPTO_CNMBR', 'Prod': 'Prod', 'VBPA': 'VBPA', 'Certificaciones': 'Certificaciones', });
lyr_Mapa_BPA_2.set('fieldImages', {'fid': 'TextEdit', 'DPTO_CNMBR': 'TextEdit', 'Prod': 'TextEdit', 'VBPA': 'TextEdit', 'Certificaciones': 'TextEdit', });
lyr_Mapa_BPA_2.set('fieldLabels', {'fid': 'no label', 'DPTO_CNMBR': 'no label', 'Prod': 'no label', 'VBPA': 'no label', 'Certificaciones': 'no label', });
lyr_Mapa_BPA_2.on('precompose', function(evt) {
    evt.context.globalCompositeOperation = 'normal';
});