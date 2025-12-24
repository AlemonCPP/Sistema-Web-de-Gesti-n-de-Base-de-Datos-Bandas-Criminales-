


async function initMap() {
  const { Map } = await google.maps.importLibrary("maps");

  map = new Map(document.getElementById("map"), {
    center: {lat:22.153483327953207 , lng:-100.97437662727536 },
    zoom: 10,
  });

var infoWindow = new google.maps.InfoWindow;
              downloadUrl('http://localhost:8080/proyectoWeb2/index/xml.php', function(data) {
                  var xml = data.responseXML;
                  var markers = xml.documentElement.getElementsByTagName('marker');
                  Array.prototype.forEach.call(markers, function(markerElem) {
                      var id_pandilla = markerElem.getAttribute('id_pandilla');
                      var nombre = markerElem.getAttribute('nombre');
                      var zona = markerElem.getAttribute('zona');
                      var descripcion = markerElem.getAttribute('descripcion');
                      var lider = markerElem.getAttribute('lider');
                      var num_integrantes = markerElem.getAttribute('num_integrantes');
                      var promedio_edad = markerElem.getAttribute('promedio_edad');
                      var horario_reunion = markerElem.getAttribute('horario_reunion');
                      var delitos = markerElem.getAttribute('delitos');
                      var faltas = markerElem.getAttribute('faltas');
                      var peligrosidad = markerElem.getAttribute('peligrosidad');
                      var direccion = markerElem.getAttribute('direccion');
                      var lugar_reunion = markerElem.getAttribute('lugar_reunion');
                      var point = new google.maps.LatLng(
                          parseFloat(markerElem.getAttribute('lat')),
                          parseFloat(markerElem.getAttribute('lng')));
                      const contentString =
                          '<div id="content">' +
                          '<div id="siteNotice">' +
                          "</div>" +
                          '<center>'+
                          '<h1 id="firstHeading" class="firstHeading">'+ nombre +  '</h1>' +
                          '</center>'+
                          '<br>'+
                          '<div id="bodyContent">' +
                          '<br>'+
                          "<p><b>" + " zona:" +zona + "</p>" +
                          "<p><b>" + " descripcion:"+ descripcion + "</p>" +
                          "<p><b>"+ " lider:" + lider + "</p>" +
                          "<p><b>" + " num_integrantes:"+ num_integrantes + "</p>" +
                          "<p><b>"+ " promedio_edad:" + promedio_edad + "</p>" +
                          "<p><b>" + " horario_reunion:"+ horario_reunion + "</p>" +
                          "<p><b>"+ " delitos:" + delitos + "</p>" +
                          "<p><b>" + " faltas:"+ faltas + "</p>" +
                          "<p><b>" + " peligrosidad:"+ peligrosidad + "</p>" +
                          "<p><b>" + " direccion:"+ direccion + "</p>" +
                          "<p><b>"+ " lugar_reunion:" + lugar_reunion + "</p>" +

                          "</p>" +
                          "</div>" +
                          "</div>";
      
      
                  
      
               
      
                      var marker = new google.maps.Marker({
                          map: map,
                          position: point,
                          //icon: image
                      });
                      marker.addListener('click', function() {
                          infoWindow.setContent(contentString);
                          infoWindow.open(map, marker);
                      });
                  });
              });


}


 
      
              // Una matriz con las coordenadas de los límites de Bucaramanga, extraídas manualmente de la base de datos GADM
      
             
      
      
          function downloadUrl(url, callback) {
              var request = window.ActiveXObject ?
                  new ActiveXObject('Microsoft.XMLHTTP') :
                  new XMLHttpRequest;
              request.onreadystatechange = function() {
                  if (request.readyState == 4) {
                      request.onreadystatechange = doNothing;
                      callback(request, request.status);
                  }
              };
              request.open('GET', url, true);
              request.send(null);
          }
      
          function doNothing() {}