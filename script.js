document.addEventListener("DOMContentLoaded", function () {
  const paymentButtons = document.querySelectorAll(".plan-btn");
  const planInput = document.getElementById("selectedPlan");
  const amountInput = document.getElementById("selectedAmount");
  const modalPlanName = document.getElementById("modalPlanName");
  const modalPlanAmount = document.getElementById("modalPlanAmount");
  const stkForm = document.getElementById("stkPushForm");
  const phoneInput = document.getElementById("phoneNumber");
  const feedbackBox = document.getElementById("stkFeedback");

  paymentButtons.forEach((button) => {
    button.addEventListener("click", function (e) {
      e.preventDefault();

      const plan = this.getAttribute("data-plan");
      const amount = this.getAttribute("data-amount");

      planInput.value = plan;
      amountInput.value = amount;
      modalPlanName.textContent = plan;
      modalPlanAmount.textContent = amount === "0" ? "FREE" : amount;

      feedbackBox.innerHTML = "";
      phoneInput.value = "";

      const paymentModal = new bootstrap.Modal(document.getElementById("paymentModal"));
      paymentModal.show();
    });
  });

  stkForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const phone = phoneInput.value.trim();
    const plan = planInput.value;
    const amount = amountInput.value;

    if (!isValidKenyanPhone(phone)) {
      showFeedback("Please enter a valid Kenyan phone number starting with 07, 01, 2547 or 2541.", "danger");
      return;
    }

    showFeedback("Processing STK Push request...", "info");

    const payload = {
      phone: normalizePhoneNumber(phone),
      plan: plan,
      amount: amount
    };

    console.log("STK Push Payload:", payload);

   fetch("stk_push.php", {
  method: "POST",
  headers: {
    "Content-Type": "application/json"
  },
  body: JSON.stringify(payload)
})
.then(response => response.json())
.then(data => {
  if (data.success) {
    showFeedback("STK Push sent. Check your phone 📲", "success");
  } else {
    showFeedback(data.message || "Payment failed", "danger");
  }
})
.catch(error => {
  console.error(error);
  showFeedback("Server error. Try again.", "danger");
});
  });

  function isValidKenyanPhone(phone) {
    const regex = /^(07\d{8}|01\d{8}|2547\d{8}|2541\d{8})$/;
    return regex.test(phone);
  }

  function normalizePhoneNumber(phone) {
    if (phone.startsWith("07") || phone.startsWith("01")) {
      return "254" + phone.substring(1);
    }
    return phone;
  }

  function showFeedback(message, type) {
    feedbackBox.innerHTML = `<div class="alert alert-${type} mt-3 mb-0">${message}</div>`;
  }
});