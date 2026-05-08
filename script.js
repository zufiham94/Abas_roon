// script.js
function initiatePayment(amount, courseName) {
    var options = {
        "key": "YOUR_RAZORPAY_KEY_ID", // You get this from Razorpay dashboard
        "amount": amount * 100, // Razorpay works in paise, so multiply by 100
        "currency": "INR",
        "name": "Kaushal Classes",
        "description": "Purchase: " + courseName,
        "image": "https://yourwebsite.com/logo.png",
        "handler": function (response){
            // This runs if payment is successful
            alert("Payment successful! Payment ID: " + response.razorpay_payment_id);
            // Here you would redirect to your PHP page to save the order
            window.location.href = `success.php?payment_id=${response.razorpay_payment_id}&course=${courseName}`;
        },
        "theme": {
            "color": "#4299e1"
        }
    };
    var rzp1 = new Razorpay(options);
    rzp1.open();
}