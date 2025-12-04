



<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="utf-8">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">

    <meta name="renderer" content="webkit">

    <meta name="csrf-token" content="vxT0BT4kE7H08APtUEWNYFXSaJemYGD6zjMzlxMh">

    <title>Admin  | Dispatch System</title>

    <!-- Tell the browser to be responsive to screen width -->

    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">



    

<link rel="stylesheet" href="{{ env('APP_URL') }}/vendor/laravel-admin/AdminLTE/bootstrap/css/bootstrap.min.css">

<link rel="stylesheet" href="{{ env('APP_URL') }}https://127.0.0.1:8000/vendor/laravel-admin/font-awesome/css/font-awesome.min.css">

<link rel="stylesheet" href="{{ env('APP_URL') }}https://127.0.0.1:8000/vendor/laravel-admin/laravel-admin/laravel-admin.css">

<link rel="stylesheet" href="{{ env('APP_URL') }}https://127.0.0.1:8000/vendor/laravel-admin/bootstrap3-editable/css/bootstrap-editable.css">

<link rel="stylesheet" href="{{ env('APP_URL') }}https://127.0.0.1:8000/vendor/laravel-admin/AdminLTE/dist/css/AdminLTE.min.css">





    <script src="{{ env('APP_URL') }}/vendor/laravel-admin/AdminLTE/plugins/jQuery/jQuery-2.1.4.min.js"></script>

    

    <!--[if lt IE 9]>

    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>

    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>

    <![endif]-->



    <style>

        #map {

            width:100%;

            height: 100vh;

        }



        #over_map {

            position: absolute;

            top: 10px;

            left: 89%;

            z-index: 99;

            background-color: #ccffcc;

            padding: 10px;

        }

        .AnyUnusedClassName {

            color: #000000;

        }

    </style>

    <script type="text/javascript" async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDFLRZ_alH-pzS4w2diu13--fyqguJVJU8&libraries=places&callback=initMap">

        </script>



</head>

<body>



<div class="row">

    <div class="col-md-12">

        <div class="map_class" id="map"></div>

    </div>

</div>

    

    <!-- Firebase -->

        <script src="https://www.gstatic.com/firebasejs/4.12.1/firebase.js"></script>

        <script>

            // Replace your Configuration here..

            var config = {

                apiKey: "AIzaSyDFLRZ_alH-pzS4w2diu13--fyqguJVJU8",

                authDomain: "locum-9fca8.firebaseapp.com",
                
                databaseURL: "https://locum-9fca8-default-rtdb.europe-west1.firebasedatabase.app",

                projectId: "locum-9fca8",
                
                storageBucket: "locum-9fca8.appspot.com",

                messagingSenderId: "718496487811",

                appId: "1:718496487811:web:2146409b87d57808433eb6",

                measurementId: "G-WYTDRZKL5D"


            };

            firebase.initializeApp(config);

        </script>



        <script>

            

            // counter for online cars...

            var cars_count = 0;



            // markers array to store all the markers, so that we could remove marker when any car goes offline and its data will be remove from realtime database...

            var markers = [];

            var map;

            var path_list = JSON.parse("{!!$path!!}");

            path_list.map(load_cars)

            function initMap() { // Google Map Initialization... 

                map = new google.maps.Map(document.getElementById('map'), {

                    zoom: 15,

                    center: new google.maps.LatLng(27.7055, 85.3440),

                    mapTypeId: 'terrain'

                });

            }



            // This Function will create a car icon with angle and add/display that marker on the map

            function AddCar(data) {

                var color = "";

                var status = "";

                if(data.val().online_status == 0){

                    color = "#C0C0C0";

                    status = "Offline";

                }else{

                    color = "#008000";

                    status = "Online";

                }

                

                if(data.val().booking.booking_status != 0){

                    color = "#FF0000";

                    status = "On Booking";

                }

                var icon = { 

                    path: 'M12,2c-4.42,0-8,3.58-8,8c0,3.67,2.43,6.76,5.75,7.79l2.82,2.82C10.36,20.66,9.72,21,9,21H6v2h4h4v-2h-3c-0.72,0-1.36-0.34-1.77-0.88l2.82-2.82C17.57,16.76,20,13.67,20,10C20,5.58,16.42,2,12,2z M12,12c-1.1,0-2-0.9-2-2s0.9-2,2-2s2,0.9,2,2S13.1,12,12,12z',

                    scale: 0.6,

                    fillColor: color, //<-- Car Color, you can change it 

                    fillOpacity: 1,

                    strokeWeight: 1,

                    anchor: new google.maps.Point(0, 5),

                    rotation: data.val().geo.bearing
                };



                var uluru = { lat: data.val().geo.lat, lng: data.val().geo.lng };



                var marker = new google.maps.Marker({

                    position: uluru,

                    icon: icon,

                    map: map

                });

    

                markers[data.key] = marker; // add marker in the markers array...

                

                marker['infowindow'] = new google.maps.InfoWindow({

                    content: 'Staff Name : '+data.val().staff_name+'<br /> Status : '+status

                });

        

                google.maps.event.addListener(marker, 'click', function() {

                    this['infowindow'].open(map, this);

                });

                

                document.getElementById("cars").innerHTML = cars_count;

            }

            

            function load_cars(data,index){

                

                var index = firebase.database().ref(data);

                index.on('child_added', function (data) {

                    cars_count++;

                    AddCar(data);

                });

    

                

                index.on('child_changed', function (data) {

                    markers[data.key].setMap(null);

                    AddCar(data);

                });

    

               

                index.on('child_removed', function (data) {

                    markers[data.key].setMap(null);

                    cars_count--;

                    document.getElementById("cars").innerHTML = cars_count;

                });

            }

            



        </script>

        

</body>

</html>

   



        