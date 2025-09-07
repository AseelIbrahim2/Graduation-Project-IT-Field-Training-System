const callback = async (email, name, phone, message, days, pass) => {
    debugger;
    const from = new FormData();
    from.append("email", email);
    from.append("name", name);
    from.append("phone", phone);
    from.append("message", message);
    from.append("pass", pass);
    from.append("days", days);
    const res = await fetch("php/new-member.php", {
        method: 'POST',
        body: from
    });
    const Resposne = await res.json();
    $.confirm({
        title: 'Congratulations!',
        type: 'green',
        content: Resposne,
        buttons: {
            Ok: {
                text: 'Ok',
                btnClass: 'btn-success',
                keys: ['enter', 'shift'], 
                action: function(){
                    $("#name").val('');
                    $("#email").val('');
                    $("#pass").val('');
                    $("#phone").val('');
                    $("#days").val('0');
                    $("#message").val('0');
                }
            } 
        } 
    });
    
}



$(document).ready(function () {

    $(".btn-member").click(function () {
        var name = $("#name").val();
        var email = $("#email").val();
        var phone = $("#phone").val();
        var message = $("#message").val();
        var days = $("#days").val();
        var pass = $("#pass").val();

        if (name == '' || name == undefined) { $("#name").css("border-color", "red"); setTimeout(function () { $("#name").css("border-color", "lightgray"); }, 3000); return }
        if (email == '' || email == undefined) { $("#email").css("border-color", "red"); setTimeout(function () { $("#email").css("border-color", "lightgray"); }, 3000); return }
        if(! /^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(email)){
            $('#message-validation').text('It should be a real email!');
            $("#email").css("border-color", "red");
            setTimeout(()=>{ 
                $('#message-validation').empty();
                $("#email").css("border-color", "lightgray");
            }, 3000);
            return;
        }
        
        if (pass == '' || pass == undefined) { $("#pass").css("border-color", "red"); setTimeout(function () { $("#pass").css("border-color", "lightgray"); }, 3000); return }
        if(! /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[$@$!%*?&])[A-Za-z\d$@$!%*?&]{8,}$/.test(pass)){
            $('#message-validation').text('The password must contain at least one uppercase letter, at least one lowercase letter, at least one number and at least one of the following symbols ($@$!%*?&) and at least 8 characters.');
            $("#pass").css("border-color", "red");
            setTimeout(()=>{ 
                $('#message-validation').empty();
                $("#pass").css("border-color", "lightgray");
            }, 5000);
            return;
        }

        if (phone == '' || phone == undefined) { $("#phone").css("border-color", "red"); setTimeout(function () { $("#phone").css("border-color", "lightgray"); }, 3000); return }
        if (message == 0 || message == undefined) { $("#message").css("border-color", "red"); setTimeout(function () { $("#message").css("border-color", "lightgray"); }, 3000); return }
        if (days == 0 || days == undefined) { $("#days").css("border-color", "red"); setTimeout(function () { $("#days").css("border-color", "lightgray"); }, 3000); return }

        callback(email, name, phone, message, days, pass);

    });

    // $(".popup").click(function () {
    //     $.confirm({
    //         title: 'Congratulations!',
    //         type: 'red',
    //         content: 'no',
    //         buttons: {
    //             Ok: {
    //                 text: 'Ok',
    //                 btnClass: 'btn-success',
    //                 keys: ['enter', 'shift'], 
    //                 action: function(){
    //                     $(".input-pass").val('');
    //                     $(".input-email").val('');
    //                 }
    //             } 
    //         } 
    //     });
    // });

    $("#admin").click(function () {
        $('#adminlogin').modal('show');
    });
    //     $(".btn-login").click(function(){
    //         var name = $("#acf-name").val(); 
    //         var pass = $("#acf-pass").val();

    //         if(name != "" && pass != "" ){
    //             alert("successfully!");
    //             // $.ajax({
    //             //     method: "post",
    //             //     url: "php/new-member.php",
    //             //     data: { name: name, email: email, phone: phone, message: message },
    //             //     success: function(response){
    //             //         alert(response);
    //             //         $("#cf-name").val('');
    //             //         $("#cf-email").val('');
    //             //         $("#cf-phone").val('');
    //             //         $("#cf-message").val('');
    //             //     }
    //             // });
    //         }else{
    //             alert("All fields must be filled in!");
    //         }
    //     });
});