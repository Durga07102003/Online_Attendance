
function tryLogin()
{
    let un=$("#txtUsername").val();
    let pw=$("#txtPassword").val();
    if(un.trim()!=="" && pw.trim()!="")
    {
       //make an ajax call
       $.ajax({
        url:"ajaxhandler/loginAjax.php",
        type:"POST",
        dataType:"json",
        data:{user_name:un,password:pw,action:"verifyUser"},
        beforeSend:function(){
            $("#diverror").hide();
            $("#lockscreen").addClass("active");
        },
        success:function(rv){
            //if the ajax call was successful, 
            //result will be in rv
            //alert(JSON.stringify(rv));
            $("#lockscreen").removeClass("active");
            if(rv['status']=="ALL OK")
            {
                document.location.replace("attendance.php");
            }
            else{
                $("#diverror").fadeIn();
                $("#errormessage").text(rv['status']);
            }
        },
        error:function(){
            //if for some reason the call was unsuccessful
            alert("oops something went wrong");
        },
       });
    }
}
//do everything only when the document is loaded
$(function(e){
    $(document).on("keyup","input",function(e){
        $("#diverror").hide();
    }); 
    $(document).on("click","#btnLogin",function(e){
        tryLogin();
    });
});