var myMap;

ymaps.ready(init);

function init () {
    
    myMap = new ymaps.Map('yandexmapapi', {
        center: [55.76, 37.64], 
        zoom: 10
    });
}