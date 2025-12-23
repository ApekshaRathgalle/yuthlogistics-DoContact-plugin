//DOMContentLoaded = for waiting until the HTML is fully loaded
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("docontact-form");
    const phoneInput = document.getElementById("phone");

    // Phone number validation - only allow digits
    phoneInput.addEventListener("input", function (e) {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10);
        }
    });

    form.addEventListener("submit", function (e) {
        e.preventDefault();//prevent default form submission

        // Validate phone number before submission
        if (phoneInput.value.length !== 10) {
            const responseBox = document.querySelector(".docontact-response");
            responseBox.className = "docontact-response error show";
            responseBox.innerHTML = "Phone number must be exactly 10 digits";
            return;
        }

        const responseBox = document.querySelector(".docontact-response");
        responseBox.className = "docontact-response";
        responseBox.innerHTML = "Submitting...";

        const formData = new FormData(form);
        formData.append("action", "docontact_submit");//tells WordPress which action to call
        
        // AJAX request
        fetch(docontact_ajax.ajax_url, {
            method: "POST",
            body: formData,
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                responseBox.className = "docontact-response success show";
                responseBox.innerHTML = data.message;
                form.reset();
            } else {o
                responseBox.className = "docontact-response error show";
                responseBox.innerHTML = data.message;
            }
        })
        .catch(() => {
            responseBox.className = "docontact-response error show";
            responseBox.innerHTML = "Something went wrong!";
        });
    });
});