$(document).ready(function(){

    //collapse
    $('.btn-coll').on('click', function() {
        var targetElement = $(this).data('targetcoll'); 
        if( $(this).is('.open') ) {
            $('.btn-coll').removeClass('open');
        } else {            
            $('.btn-coll').removeClass('open');
            $(this).addClass('open');     
             
        }
               
        abrirCollapse(targetElement);
        return false;
    });

    function abrirCollapse(targetElement) {
        if( $('#'+targetElement).is('.show') ) {
            $('.c-coll .contenido').removeClass('show');
            console.log('its close');
        } else {
            $('.c-coll .contenido').removeClass('show');
            $('#'+targetElement).addClass('show');
            console.log('its show');
        }
    }   

});

//Char js
var fnfhDoughnut = document.getElementById('fnfhDoughnut');
var fnfhDoughnutChart = new Chart(fnfhDoughnut, {
    type: 'doughnut',
    data: {
        labels: ['Área Económica y Difusión', 'Desarrollo Tecnológico', 'Mercadeo y Comercialización'],
        datasets: [{
            data: [50, 20, 30],
            backgroundColor: [
                '#FFE200',
                '#7ED320',
                '#FF0000'
            ],
        }]
    }
});

var fnfhBar01 = document.getElementById('fnfhBar01');
var fnfhBar01Chart = new Chart(fnfhBar01, {
    type: 'bar',
    data: {
        labels: ['00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00', '00:00'],
        datasets: [{
            label: '# of Votes',
            data: [10, 18, 20, 30, 20, 15, 16, 25, 30, 22, 19, 19, 10, 6, 8, 4],
            backgroundColor: [
                '#FF0000',
                '#7ED320',
                '#FFE200',
                '#FFB000',
                '#FF0000',
                '#7ED320',
                '#FFE200',
                '#7ED320',
                '#FF0000',
                '#7ED320',
                '#FFE200',
                '#FFB000',
                '#FF0000',
                '#7ED320',
                '#FFE200',
                '#FFB000'
            ],
        }]
    }
});

var fnfhBar02 = document.getElementById('fnfhBar02');
var fnfhBar02Chart = new Chart(fnfhBar02, {
    type: 'bar',
    data: {
        labels: ['00:00', '00:00', '00:00', '00:00', '00:00'],
        datasets: [{
            label: '# of Votes',
            data: [10, 18, 20, 30, 20],
            backgroundColor: [
                '#FF0000',
                '#7ED320',
                '#FFE200',
                '#FFB000',
                '#FF0000'
            ],
        }],
    }
});

var fnfhBar03 = document.getElementById('fnfhBar03');
var fnfhBar03Chart = new Chart(fnfhBar03, {
    type: 'horizontalBar',
    data: {
        labels: ['00:00', '00:00', '00:00', '00:00', '00:00'],
        datasets: [{
            label: '# of Votes',
            data: [10, 18, 20, 30, 20],
            backgroundColor: [
                '#FF0000',
                '#7ED320',
                '#FFE200',
                '#FFB000',
                '#FF0000'
            ],
        }],
    }
});