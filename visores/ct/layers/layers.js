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
var format_Componente_Tcnico_2 = new ol.format.GeoJSON();
var features_Componente_Tcnico_2 = format_Componente_Tcnico_2.readFeatures(json_Componente_Tcnico_2, 
            {dataProjection: 'EPSG:4326', featureProjection: 'EPSG:3857'});
var jsonSource_Componente_Tcnico_2 = new ol.source.Vector({
    attributions: ' ',
});
jsonSource_Componente_Tcnico_2.addFeatures(features_Componente_Tcnico_2);
var lyr_Componente_Tcnico_2 = new ol.layer.Vector({
                declutter: false,
                source:jsonSource_Componente_Tcnico_2, 
                style: style_Componente_Tcnico_2,
                popuplayertitle: 'Componente_Técnico',
                interactive: true,
                title: '<img src="styles/legend/Componente_Tcnico_2.png" /> Componente_Técnico'
            });

lyr_GoogleHybrid_0.setVisible(true);lyr_Mapa_Base_1.setVisible(true);lyr_Componente_Tcnico_2.setVisible(true);
var layersList = [lyr_GoogleHybrid_0,lyr_Mapa_Base_1,lyr_Componente_Tcnico_2];
lyr_Componente_Tcnico_2.set('fieldAliases', {'fid': 'fid', 'DPTO_CNMBR': 'DPTO_CNMBR', 'Org Atendidas': 'Org Atendidas', 'Ventas Conjuntas': 'Ventas Conjuntas', 'Talleres fort': 'Talleres fort', 'Visitas': 'Visitas', });
lyr_Componente_Tcnico_2.set('fieldImages', {'fid': 'TextEdit', 'DPTO_CNMBR': 'TextEdit', 'Org Atendidas': 'TextEdit', 'Ventas Conjuntas': 'TextEdit', 'Talleres fort': 'TextEdit', 'Visitas': 'TextEdit', });
lyr_Componente_Tcnico_2.set('fieldLabels', {'fid': 'no label', 'DPTO_CNMBR': 'no label', 'Org Atendidas': 'no label', 'Ventas Conjuntas': 'no label', 'Talleres fort': 'no label', 'Visitas': 'no label', });
lyr_Componente_Tcnico_2.on('precompose', function(evt) {
    evt.context.globalCompositeOperation = 'normal';
});