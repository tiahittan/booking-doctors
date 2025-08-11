<!DOCTYPE HTML>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ENT Care Hub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
<link rel="stylesheet" href="projectstyle.css">
</head>
<body>
<?php

// to access the php database
require_once __DIR__ . '/config.php';
$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
  die("Connection failed: " . mysqli_connect_error());
}

// Data for each clinic
$sql="SELECT * FROM clinics";
$result = mysqli_query($conn, $sql);
$clinics=[];

if (mysqli_num_rows($result) > 0){
  while ($row = mysqli_fetch_array($result)){
    $clinics[]=$row;
  }
}

// Data for each speciality
$sql2="SELECT * FROM specialities";
$result2 = mysqli_query($conn, $sql2);
$specialities=[];

if (mysqli_num_rows($result2) > 0){
  while ($row = mysqli_fetch_array($result2)){
    $specialities[]=$row;
  }
}

// joins consultants and consultant schedule table based on matching consultant id
$sql3="SELECT b.id, b.name, b.consultation_fee, b.speciality_id, b.clinic_id FROM consultants b INNER JOIN consultant_schedule s ON b.id = s.consultant_id GROUP BY b.id, b.name, b.consultation_fee, b.speciality_id, b.clinic_id" ;
$result3 = mysqli_query($conn, $sql3);
$doctors=[];

if (mysqli_num_rows($result3) > 0){
  while ($row = mysqli_fetch_array($result3)){
    $doctors[]=$row;
  }
}

// Data for the schedule of each consultant
$sql4="SELECT * FROM consultant_schedule";
$result4 = mysqli_query($conn, $sql4);
$schedule=[];

if (mysqli_num_rows($result4) > 0){
  while ($row = mysqli_fetch_array($result4)){
    $schedule[]=$row;
  }
}

// Data for the booked dates of each consultant
$sql5="SELECT * FROM bookings";
$result5 = mysqli_query($conn, $sql5);
$bookings=[];

if (mysqli_num_rows($result5) > 0){
  while ($row = mysqli_fetch_array($result5)){
    $bookings[]=$row;
  }
}

// Data for the reviews
$sql6="SELECT  * FROM reviews";
$result6 = mysqli_query($conn, $sql6);
$reviews=[];

if (mysqli_num_rows($result6) > 0){
  while ($row = mysqli_fetch_array($result6)){
    $reviews[]=$row;
  }
}

mysqli_close($conn);
?>

    <nav class="navbar navbar-expand-sm " style="margin:0%;height: 15vh;">
        <div class="container">
        <a class="navbar-brand" href="#">
        <img src="navlogo.png" alt="Logo" id="navlogo">
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
        <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="collapsibleNavbar" style="background-color:#f0e9e1;border-radius: 10px;">
        <ul class="navbar-nav">
        <li class="nav-item">
        <a class="nav-link active" href="#">About</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#appointmentdiv">Find Appointments</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#box1">Locations</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#box2">FAQ</a>
        </li>
        <li class="nav-item">
        <a class="nav-link" href="#contactus">Contact us</a>
        </li>
        </ul>
        </div>
        </div>
    </nav>


<div class="container-fluid" style="margin:0%;height: 85vh;" id="menu">
  <div class="row" id="rowm">
        <div class="col-sm-6" id="pic">
        <img src="menulogo.png" alt="Logo" id="menulogo">
        </div>
        <div class="col-sm-6" >
          <h1>Welcome to</h1>
          <br>
          <h1>ENT Care Hub</h1>
          <br>
          <h2>UK’s no. 1 ENT health centre</h2>
        </div>
  </div>
</div>


<div class="container-fluid" style="padding:5%; min-height: 100vh;" id="appointmentdiv">
    <div class="row">
    <h2>Appointment Availability</h2>
    </div>
    <div class="row">
        <div class="col-sm-3" >
          <p>Appointment Date</p>
        </div>
        <div class="col-sm-3" >
          <p>Clinic</p>
        </div>
        <div class="col-sm-3" >
          <p>Speciality</p>
        </div>
    </div>
    <!--Allows users to find doctors based on the filters date, clinic and specilality-->
    <form id="appointment">
    <div class="row">
        <div class="col-sm-3" id="datedropdown">
          <input type="date" id="appointmentdate" name="appointmentdate" required>  
        </div>

        <div class="col-sm-3" >
          <select class="form-select" id="clinicdropdown" name="clinicdropdown" required>
            <option value="">Select</option>
            <?php
              foreach ($clinics as $row){
                echo "<option value='" .  $row['id'] . "'>" . $row['name'] .  "</option>";
              }
            ?>
          </select>
          
        </div>

        <div class="col-sm-3" >
          <select class="form-select" id="specialitydropdown" name="specialitydropdown" required>
            <option value="">Select</option>
            <?php
              foreach ($specialities as $row){
                echo "<option value='" .  $row['id'] . "'>" . $row['speciality'] .  "</option>";
              }
            ?>
          </select>
        </div>

        <div class="col-sm-3" >
          <button type="submit" class="btn btn-primary" id="submitbutton">Submit</button>
        </div>
    </div>
    </form>
    
    <!--Section for finding clinics near your area-->
    <div class="row" id="result">
    </div>
</div>

<div class="container-fluid"  id="row2">
    <div class="row">
        <div class="col-sm-5" style="background-color:#1f4a7a; border-radius: 20px; padding:2%; transition: all 0.3s ease;" id="box1">
          <h2>Not sure which clinic to choose?</h2><br>
          <p>Find clinic nearest to you</p>
          <a>
            <p>Click here for more</p>
          </a>
        </div>
        <div class="col-sm-2">
        </div>
        <div class="col-sm-5" style="background-color:#1f4a7a; border-radius: 20px; padding:2%; transition: all 0.3s ease;" id="box2">
        <h2>FAQ</h2><br>
        <p>Find the answers you need</p>
        </div>
    </div>
</div>

<div class="container-fluid" style="background-color:#162942; color:white; padding:5%;" id="contactus">
  <!--Extra information about the clinic-->
  <div class="row">
      <div class="col-sm-5" >
        <h2>Contact us</h2>
        <p>Phone: +44 123 456 7890</p>
        <p>Email: inquiries@enthub.com</p>
        <p>Emergency Services: 999</p>
      </div>
      <div class="col-sm-2">
        </div>
      <div class="col-sm-5" >
        <h2>Open Times</h2>
        <p>Monday–Friday: 9:00am–4:00pm</p>
        <p>Saturday: 9:00am–1:00pm</p>
        <p>Sunday: Closed</p>
      </div>
    </div>
</div>

<script>
  
  let doctors = <?php echo json_encode($doctors); ?>;
  let schedule = <?php echo json_encode($schedule); ?>;
  let bookings = <?php echo json_encode($bookings); ?>;
  let reviews = <?php echo json_encode($reviews); ?>;
  document.getElementById('appointment').addEventListener('submit', function(event) {
    
    if (document.getElementById('clinicdropdown').value != "" || document.getElementById('specialitydropdown').value !="") {
      event.preventDefault();
    }
    
    let foundspeciality= false;
    let founddoctor= false;
    let doctorbusy= false;
    let doctorbusyname= "";
    let outputresult="";
    let founddoctorid=[];
    let date= new Date(document.getElementById('appointmentdate').value);
    let day= date.getDay()
    if(day==0){
      day=6;
    }
    else{
      day-=1;
    }
    
    

    // displays info of available doctors based on selected filters
    for (let i = 0; i < doctors.length; i++) {
      if (document.getElementById('clinicdropdown').value == doctors[i].clinic_id) {
        if (document.getElementById('specialitydropdown').value == doctors[i].speciality_id) { 
          foundspeciality= true;
          for(let k = 0; k < bookings.length; k++){
            let bookingDate = new Date(bookings[k].booking_date).toISOString().split('T')[0];
            let selectedDate = new Date(document.getElementById('appointmentdate').value).toISOString().split('T')[0];
            if(bookings[k].consultant_id==doctors[i].id && bookingDate==selectedDate){
              doctorbusy=true;
              doctorbusyname=doctors[i].name;
              break;
            }
          }
          if(doctorbusy==false){
            for(let j=0;j<schedule.length;j++){
              if(schedule[j].consultant_id==doctors[i].id && schedule[j].weekday==day){
                founddoctor= true;
                founddoctorid.push(doctors[i].id);
                outputresult += `<div class="row" style="border: 2px solid white; margin:1%; padding:1%; display: flex; align-items: center; border-radius: 20px; color:black; background-color: white;">` + 
                        `<div class="col-sm-3" >` +
                        `<img style="width: clamp(10px, 20vw, 300px);" alt="Image of ` + doctors[i].name + `" src="`+ doctors[i].name + `.png">` + `</div>` +
                        `<div class="col-sm-3" >` +
                        `<h3>` + doctors[i].name + `</h3>` + 
                        `<br>` + 
                        `<p style="color:black;">Consultation fee: £` + doctors[i].consultation_fee + `</p>`+ 
                        `<br>` + 
                        `<p style="color:black;" id="averages` + doctors[i].id + `">`+  `</p>`+
                        `</div>`+
                        `<div class="col-sm-3" >` + 
                        `<canvas id="chart`+doctors[i].id+`" style="width:100%;max-width:600px; ">`+`</canvas>`+
                        `</div>`+
                        `<div class="col-sm-3" >` + 
                        `<canvas id="donut`+doctors[i].id+`" style="width:100%;max-width:600px; ">`+`</canvas>`+
                        `</div>`+
                        `</div>`; 

                      
              }
            }
          }
          
            
        }
      }
       
    }

    
   
    
    //Catches if speciality not availablle in the clinic or doctor not working that day
    if(foundspeciality==false){
      outputresult+="This speciality is not available at this clinic"
    }
    else if(doctorbusy==true){
      outputresult+=doctorbusyname + " is not available on this date"
    }
    else if(founddoctor==false){
      outputresult+="No doctors available on this day"
    }
    
    
    document.getElementById('result').innerHTML = outputresult;
    
    for(let y=0;y<founddoctorid.length;y++){
      let xValues = [1, 2, 3, 4, 5];
      let yValues = [];
      let bar1=0,bar2=0,bar3=0,bar4=0,bar5=0, yess=0, nos=0;
      let barColors = ["#2280b5", "#2280b5","#2280b5","#2280b5","#2280b5"];
      let yy=founddoctorid[y];
      
      for(let x=0;x<reviews.length;x++){
        if(reviews[x].consultant_id==yy){
          if(reviews[x].recommend=="Yes"){
            yess+=1;
          }
          else{
            nos+=1;
          };

          switch(parseInt(reviews[x].score)){
            case 1:
              bar1+=1;
              break;

            case 2:
              bar2+=1;
              break;

            case 3:
              bar3+=1;
              break;

            case 4:
              bar4+=1;
              break;

            default:
              bar5+=1; 
          }
        }
      }
      let average=(bar1+bar2*2+bar3*3+bar4*4+bar5*5)/(bar1+bar2+bar3+bar4+bar5);
      document.getElementById("averages" + yy).innerHTML = "Average reviews: " + average.toFixed(2);
      yValues=[bar1,bar2,bar3,bar4,bar5];
      let myChart = document.getElementById("chart" + yy);
      let mydonut = document.getElementById("donut" + yy);

      new Chart(mydonut, {
      type: "doughnut",
      data: {
        labels: ["Yes","No"],
        datasets: [{
          backgroundColor: ["#162942","#efcaa6"],
          data: [yess,nos],
        }]
      },
      options: {
        title: {
          display: true,
          text: "Would customers recommend?"
        }
      }
      });

      new Chart(myChart, {
      type: "horizontalBar",
      data: {
        labels: xValues,
        datasets: [{
          backgroundColor: barColors,
          data: yValues
        }]
      },
      options: {
        legend: {display: false},
        scales: {
          yAxes: [{
            gridLines: { display: false },
            ticks: {
              
              beginAtZero: true
            }
          }],
          xAxes: [{ 
            gridLines: { display: false }, 
          }],
        },

        
      }
    });

    }

  });
  
    


</script>



</body>
</html>