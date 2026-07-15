$(document).ready(function () {
    $("form").submit(function (e) {
        e.preventDefault();

        var formData = new FormData(this);
        showLoading();

        $.ajax({
            type: "POST",
            url: "include/ajax/sendmail.php",
            data: formData,
            processData: false,
            contentType: false,
            success: function (mailresponse) {
                console.log(mailresponse);
                if (mailresponse.trim().toLowerCase() === 'sent') 
                {
                hideLoading();
                swal("Good job!", "Thank you for Apply!", "success");
                $('form')[0].reset();
                }
                else{
                    hideLoading();
                    swal("Something went wrong v!","sorry","error");
                }
            },
            error: function (mailerror) {
                hideLoading();
                swal("Something went wrong!","sorry","error");
                console.log(mailerror);
            }

        });

    });
});

function showLoading() {
    document.getElementById('loading').style.display = 'block';
}
function hideLoading() {
    document.getElementById('loading').style.display = 'none';

}
