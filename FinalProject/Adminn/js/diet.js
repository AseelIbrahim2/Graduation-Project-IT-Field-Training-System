$(document).ready(function(){
    $('.btn-start').click(function(){
        $('#dietingModal').modal('show');
    });

    $('.out').click(function(){
        window.open("http://localhost/healthy_life_force/","_self");
    });

    $('.btn-gender-one').click(function(){
        var form_data = '<div class="form-row form-submit-data"><div class="form-group col-md-6"><label for="inputEmail4">Age</label><input type="number" class="form-control" id="Age" placeholder="Age" min="1"></div><div class="form-group col-md-6"><label for="inputEmail4">Weight</label><input type="number" class="form-control" id="Weight" placeholder="Weight" min="1"></div><div class="form-group col-md-6"><label for="inputEmail4">Length</label><input type="number" class="form-control" id="Length" placeholder="Length" min="1"></div>';
        form_data += 
        '<div class="form-group col-md-6">'+
            '<label for="inputEmail4">Which one do you prefer?</label>'+
            '<select class="form-control" id="fruitORvegetables" name="fruitORvegetables" aria-label="Default select example">'+
                '<option value="0" selected>-- Select One --</option>'+
                '<option value="Vegetables">Vegetables</option>'+
                
                '<option value="Fruit">Fruit</option>'+
            '</select>'+
        '</div>'+
        '<div class="form-group col-md-6">'+
            '<label for="inputEmail4">What kind of food do you prefer?</label>'+
            '<select class="form-control" id="food" name="food" aria-label="Default select example">'+
                '<option value="0" selected>-- Select Food --</option>'+
                '<option value="Chickens">Chickens</option>'+
                '<option value="Fish">Fish</option>'+
                '<option value="Meat">Meat</option>'+
            '</select>'+
        '</div>'+
        '<div class="form-group col-md-6">'+
            '<label for="inputEmail4">How many hours do you sleep a day?</label>'+
            '<select class="form-control" id="hours" name="hours" aria-label="Default select example">'+
                '<option value="0" selected>-- Select Hours --</option>'+
                '<option value="6h">6 hours</option>'+
                '<option value="8h">8 hours</option>'+
                '<option value="More">More</option>'+
            '</select>'+
        '</div><div class="form-group col-md-12"><button type="submit" class="form-control btn-next-form" id="submit-button" name="submit"  >Next</button></div></div>';
            
        $(".body-diet").empty();
        $(".body-diet").append(form_data);
        $('.btn-next-form').click(function(){
            var age = $("#Age").val();
            var weight = $("#Weight").val();
            var length = $("#Length").val();
            var fruitORvegetables = $("#fruitORvegetables").val();
            var food = $("#food").val();
            var hours = $("#hours").val();

            if(age == '' || age == undefined){
                $('#Age').css("border-color","red");
                setTimeout(function(){$('#Age').css("border-color","lightgray");},2000);return
            }
            if(weight == '' || weight == undefined){
                $('#Weight').css("border-color","red");
                setTimeout(function(){$('#Weight').css("border-color","lightgray");},2000);return
            }
            if(length == '' || length == undefined){
                $('#Length').css("border-color","red");
                setTimeout(function(){$('#Length').css("border-color","lightgray");},2000);return
            }
            if (fruitORvegetables == 0 || fruitORvegetables == undefined) { $("#fruitORvegetables").css("border-color", "red"); setTimeout(function () { $("#fruitORvegetables").css("border-color", "lightgray"); }, 3000); return }
            if (food == 0 || food == undefined) { $("#food").css("border-color", "red"); setTimeout(function () { $("#food").css("border-color", "lightgray"); }, 3000); return }
            if (hours == 0 || hours == undefined) { $("#hours").css("border-color", "red"); setTimeout(function () { $("#hours").css("border-color", "lightgray"); }, 3000); return }
            
            $.ajax({
                method: "post",
                url: "php/suggest_table.php",
                data: { age: age, weight: weight, length: length, fruitORvegetables: fruitORvegetables, food: food, hours: hours},
                success: function(response){
                    // alert(response);
                    $(".body-diet").empty();
                    $(".body-diet").append(response);
                }
            });
        });
        
    });

    $('.btn-gender-two').click(function(){
        var form_data = '<div class="form-row form-submit-data"><div class="form-group col-md-6"><label for="inputEmail4">Age</label><input type="number" class="form-control" id="Age" placeholder="Age"></div><div class="form-group col-md-6"><label for="inputEmail4">Weight</label><input type="number" class="form-control" id="Weight" placeholder="Weight"></div><div class="form-group col-md-6"><label for="inputEmail4">Length</label><input type="number" class="form-control" id="Length" placeholder="Length"></div>';
        form_data += 
        '<div class="form-group col-md-6">'+
            '<label for="inputEmail4">Which one do you prefer?</label>'+
            '<select class="form-control" id="fruitORvegetables" name="fruitORvegetables" aria-label="Default select example">'+
                '<option value="0" selected>-- Select One --</option>'+
                '<option value="Vegetables">Vegetables</option>'+
                '<option value="Fruit">Fruit</option>'+
            '</select>'+
        '</div>'+
        '<div class="form-group col-md-6">'+
        '<label for="inputEmail4">What kind of food do you prefer?</label>'+
        '<select class="form-control" id="food" name="food" aria-label="Default select example">'+
            '<option value="0" selected>-- Select Food --</option>'+
            '<option value="Chickens">Chickens</option>'+
            '<option value="Fish">Fish</option>'+
            '<option value="Meat">Meat</option>'+
        '</select>'+
    '</div>'+
    '<div class="form-group col-md-6">'+
        '<label for="inputEmail4">How many hours do you sleep a day?</label>'+
        '<select class="form-control" id="hours" name="hours" aria-label="Default select example">'+
            '<option value="0" selected>-- Select Hours --</option>'+
            '<option value="6h">6 hours</option>'+
            '<option value="8h">8 hours</option>'+
            '<option value="More">More</option>'+
        '</select>'+
    '</div><div class="form-group col-md-12"><button type="submit" class="form-control btn-next-form" id="submit-button" name="submit"  >Next</button></div></div>';
        $(".body-diet").empty();
        $(".body-diet").append(form_data);
        $('.btn-next-form').click(function(){
            var age = $("#Age").val();
            var weight = $("#Weight").val();
            var length = $("#Length").val();
            var fruitORvegetables = $("#fruitORvegetables").val();
            var food = $("#food").val();
            var hours = $("#hours").val();

            if(age == '' || age == undefined){
                $('#Age').css("border-color","red");
                setTimeout(function(){$('#Age').css("border-color","lightgray");},2000);return
            }
            if(weight == '' || weight == undefined){
                $('#Weight').css("border-color","red");
                setTimeout(function(){$('#Weight').css("border-color","lightgray");},2000);return
            }
            if(length == '' || length == undefined){
                $('#Length').css("border-color","red");
                setTimeout(function(){$('#Length').css("border-color","lightgray");},2000);return
            }
            if (fruitORvegetables == 0 || fruitORvegetables == undefined) { $("#fruitORvegetables").css("border-color", "red"); setTimeout(function () { $("#fruitORvegetables").css("border-color", "lightgray"); }, 3000); return }
            if (food == 0 || food == undefined) { $("#food").css("border-color", "red"); setTimeout(function () { $("#food").css("border-color", "lightgray"); }, 3000); return }
            if (hours == 0 || hours == undefined) { $("#hours").css("border-color", "red"); setTimeout(function () { $("#hours").css("border-color", "lightgray"); }, 3000); return }
            
            $.ajax({
                method: "post",
                url: "php/suggest_table.php",
                data: { age: age, weight: weight, length: length, fruitORvegetables: fruitORvegetables, food: food, hours: hours},
                success: function(response){
                    // alert(response);
                    $(".body-diet").empty();
                    $(".body-diet").append(response);
                }
            });
        });

    });

});

