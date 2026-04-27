function tryLogin() {
    let un = $("#txtUsername").val();
    let pw = $("#txtPassword").val();
    if (un.trim() !== "" && pw.trim() != "") {
        $.ajax({
            url: "ajaxhandler/loginAjax.php",
            type: "POST",
            dataType: "json",
            data: { user_name: un, password: pw, action: "verifyUser" },
            beforeSend: function () {
                $("#diverror").hide();
                $("#lockscreen").addClass("active");
            },
            success: function (rv) {
                $("#lockscreen").removeClass("active");
                if (rv['status'] == "ALL OK") {
                    document.location.replace("attendance.php");
                }
                else {
                    $("#diverror").fadeIn();
                    $("#errormessage").text(rv['status']);
                }
            },
            error: function () {
                alert("oops something went wrong");
                $("#lockscreen").removeClass("active");
            },
        });
    }
}
$(function (e) {
    $(document).on("keyup", "input", function (e) {
        $("#diverror").hide();
    });
    $(document).on("click", "#btnLogin", function (e) {
        tryLogin();
    });
});