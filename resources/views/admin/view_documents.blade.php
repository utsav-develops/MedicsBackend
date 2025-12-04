<div class="container">
    <div class="col-lg-8">
        <div class="table-responsive">  
        <?php
                 if($id_proof != '' || $id_proof !== null){
                   $profile_image = env('APP_URL').'/uploads/'.$id_proof; 
                 }else{
                   $profile_image = env('IMG_URL').'uploads/images/avatar.png'; 
                 }
                 
                 $speciality_image = env('APP_URL').'/uploads/'.$speciality_image; 
                 $speciality_certificate = env('APP_URL').'/uploads/'.$speciality_certificate; 
                 $speciality_insurance = env('APP_URL').'/uploads/'.$speciality_insurance;
                 $speciality_dbs = env('APP_URL').'/uploads/'.$speciality_dbs;
                 $speciality_vaccine = env('APP_URL').'/uploads/'.$speciality_vaccine;
        ?>
          <table class="table">
              <tbody>
              <tr>
                <th>Id Proof</th>
                <td><img src="{{$profile_image}}" alt="tag"></td>
              </tr>
              <tr>
                <th>ID Proof Image</th>
                <td><img src="{{$speciality_image}}" alt="tag"></td>
              </tr>
              </tbody>
              <tr>
                <th>Registration Certificate</th>
                <td><img src="{{$speciality_certificate}}" alt="tag"></td>
              </tr>
              <tr>
                <th>Indemnity Insurance</th>
                <td><img src="{{$speciality_insurance}}" alt="tag"></td>
              </tr>
               <tr>
                <th>DBS</th>
                <td><img src="{{$speciality_dbs}}" alt="tag"></td>
              </tr>
               <tr>
                <th>Vaccine</th>
                <td><img src="{{$speciality_vaccine}}" alt="tag"></td>
              </tr>
             
          </table>
        </div>
        
    </div>
    
    <div class="col-md-2 col-md-offset-2">
        <a href='/admin/staffs' class='btn btn-info pull-right' style='margin-right:20px;'>Back</a>
    </div>
    
</div>