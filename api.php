<html>
    <head>
        <title>Google API</title>
        <style>
            *{
                margin: 0px;
                padding: 0px;
            }
            #m1
            {
                height: 500px;
                width: 1000px;
            }
        </style>
    </head>
    <body>
        <div id="m1"></div>
        <script>
            function map()
            {
                var loc={lat:22.974230,lng:72.487988};
                var map=new google.maps.Map(document.getElementById("m1"),
                {
                    zoom: 4,
                    center: loc
                });
                var marker=new google.maps.Marker({
                    position: loc,
                    map: map 
                }); 
            }
       </script>
       <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBNtx2Ga-GT_dL0DE5RBwaUvprKadqhsrw&callback=map"></script>
    </body>
</html>