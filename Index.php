<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style1.css">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js">
    </script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
    <!-- for popper cdn -->
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <!-- for bootstrap js cdn -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

</head>
<body>
    <div id="banner" class="">
        <div class="container">
            <div class="row">
                <div class="col-md-10 col-lg-12">
                    <div class="banner-title">
                        <div class="row">
                            <div class="col-md-11 ac"><button type="submit" class="btn btn-primary" value="Ready to Ride?" name="submit"><a href="data.html">Ready to Ride?</a></button></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container section">
        <div class="row">
            <div class="col-md-4 col-sm-6">
                <div class="service-box">
                    <ion-icon name="car-outline"></ion-icon>
                    <h3>Travel at low price</h3>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing
                        elit. Accusamus, ullam!</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="service-box">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <h3>Secure travel</h3>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing
                        elit. Accusamus, ullam!</p>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="service-box">
                    <ion-icon name="location-outline"></ion-icon>
                    <h3>Locate wherever you want to go</h3>
                    <p>Lorem ipsum dolor sit amet consectetur adipisicing
                        elit. Accusamus, ullam!</p>
                </div>
            </div>
        </div>
    </div>
    <div id="m1" class="mapcss"></div>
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
    
    <div class="row imgcss">
        <div class="col-md-5 is">
            <img src="img/sidepic.jpg" alt="" height="350px" width="550px">
        </div>
        <div class="col-md-7 sideimagetext">
            <h3 class="my-3">Your Safety and security measures</h3>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Dignissimos saepe deserunt delectus laboriosam alias, quisquam cumque sint aut tenetur numquam possimus perferendis dolorum nesciunt eos repellendus voluptatum explicabo! Optio magni magnam culpa sit dolores amet beatae impedit modi, quod nemo repellat unde, reiciendis quaerat voluptatum? Similique illum dignissimos inventore autem sapiente at possimus totam minima quod, beatae deserunt ut dicta quae, a vel quos dolor aspernatur ducimus sit! Ullam est quasi minima aut impedit atque dolorum molestiae ea provident incidunt, officia totam blanditiis. Itaque et praesentium culpa quam dolore eaque vel excepturi odio, enim numquam dolor iure, dolores soluta quaerat.</p>
        </div>
    </div>
    <h1 class="hctext my-4">Help Center</h1>
    <div class="row p-2">
        <div class="col-md-12 cardcss">
            <div class="card-deck">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">How do i book a carpool ride</h5>
                    <p class="card-text">You can book a carpool ride on our website. Simply search for your destination, choose the date you want to travel and pick the carpool that suits you best! Some rides can be booked instantly, while other rides require manual approval from the driver. Either way, booking a carpool ride is fast, simple and easy.</p>
                    </div>
                </div>
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">How do i publish a car ride</h5>
                    <p class="card-text">Offering a carpool ride is easy. To publish your ride. Indicate your departure and arrival points, the date and time of your departure, how many passengers you can take and the price per seat. You’ll also need to choose how you want to accept bookings (either automatically or manually), and you have the option of adding any important details you think your passengers should know about. Then tap ‘Publish ride’ and you’re done!</p>
                    </div>
                </div>           
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12 cardcss">
            <div class="card-deck">
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">What are benefits of carpool</h5>
                    <p class="card-text">There are multiple advantages to carpooling, over other means of transport. Travelling by carpool is usually more affordable, especially for longer distances. Carpooling is also more eco-friendly, as sharing a car means there will be fewer cars on the road, and therefore fewer emissions. Taking a carpool ride is also a safe way to travel in the current times. Because there are only a few people in a car, you have fewer points of contact and there’s less risk than other travel options.</p>
                    </div>
                </div>
                <div class="card">
                  <div class="card-body">
                    <h5 class="card-title">How much a ride cost</h5>
                    <p class="card-text">The costs of a carpool ride can vary greatly, and depend on factors like distance, time of departure, the demand of that ride and more. It is also up to the driver to decide how much to charge per seat, so it’s hard to put an exact price tag on a ride. Check out some of our top carpool destinations to get an idea of price, or start searching for your next carpool ride on blablacar.com.</p>
                    </div>
                </div>        
        </div>
    </div>
</body>
</html>