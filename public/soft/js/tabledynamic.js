      var tablephone = document.getElementById("dynamicAddRemovephone");
      var j = tablephone.tBodies[0].rows.length;
      $("#dynamic-ar-phone").click(function () {
         j++;
         $("#dynamicAddRemovephone").append('<tr><td><input type="text" name="addphoneInputFields[' + j + '][num]" class="form-control" value="" pattern="[0-9]{8}" title="Le numéro de téléphone doit comporter 8 numéro" required></td><td><button type="button" class="btn iq-bg-danger btn-rounded btn-sm my-0 remove-input-field-phone">supprimer</button</td></tr>');
      });
      $(document).on('click', '.remove-input-field-phone', function () {
         $(this).parents('tr').remove();
      });
      var tableemail = document.getElementById("dynamicAddRemoveemail");
      var k = tableemail.tBodies[0].rows.length;
      $("#dynamic-ar-email").click(function () {
         k++;
         $("#dynamicAddRemoveemail").append('<tr><td><input type="text" name="addemailInputFields[' + k + '][name]" class="form-control" value="" required></td><td><input type="email" name="addemailInputFields[' + k + '][value]" class="form-control" value="" pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,4}$" title="Entrer un email valide" placeholder="Email" required></td><td><button type="button" class="btn btn-outline-danger remove-input-field-email">supprimer</button</td></tr>');
      });
      $(document).on('click', '.remove-input-field-email', function () {
         $(this).parents('tr').remove();
      });
  
      var tableH = document.getElementById("dynamicAddRemoveH");
      var h = tableH.tBodies[0].rows.length;
      $("#dynamic-ar-H").click(function () {
         h++;
         $("#dynamicAddRemoveH").append('<tr><td><select class="form-control" id="exampleFormControlSelect2"name="addHInputFields[' + h + '][name]"><option value="inscription">inscription</option><option value="ouverture">ouverture</option><option value="affectation">affectation</option><option value="fermeture">fermeture</option><option value="transfert">transfert</option></select></td><td><input type="date" name="addHInputFields[' + h + '][date]" class="form-control"value="" required/></td><td><button type="button"class="btn btn-outline-danger remove-input-field-H">supprimer</button></td></tr>');
      });
      $(document).on('click', '.remove-input-field-H', function () {
         $(this).parents('tr').remove();
      });

      

        
      
  