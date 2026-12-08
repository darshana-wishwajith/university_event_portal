// Checkout page: simulated payment for a paid event

// The payment method that is picked: card, wallet or bank
function selectedMethod() {
  return document.querySelector('input[name="method"]:checked').value;
}

// Show the card form only when "Card" is picked
function methodChange() {
  const isCard = selectedMethod() == "card";
  document.getElementById("cardFields").classList.toggle("hidden", !isCard);
  document.getElementById("otherMethodNote").classList.toggle("hidden", isCard);
}

// Put a space after every 4 digits: 4242 4242 4242 4242
function formatCardNumber(input) {
  const digits = input.value.replace(/[^0-9]/g, "").slice(0, 16);
  input.value = digits.replace(/(.{4})/g, "$1 ").trim();
}

function payNow(eventId) {
  const fields = ["cardName", "cardNumber", "expiry", "cvc"];
  fields.forEach(clearFieldError);

  const form = new FormData();
  form.append("eventId", eventId);
  form.append("method", selectedMethod());
  fields.forEach(function (id) {
    form.append(id, document.getElementById(id).value);
  });

  // Show the "processing" popup while the server works
  openModal("processingModal");
  const startTime = Date.now();

  const request = new XMLHttpRequest();
  request.onreadystatechange = function () {
    if (request.readyState == 4 && request.status == 200) {
      const response = JSON.parse(request.responseText);

      // Keep the popup for at least 1.5 seconds so it feels like a real payment
      const wait = Math.max(0, 1500 - (Date.now() - startTime));
      setTimeout(function () {
        closeModal("processingModal");

        if (response.success) {
          window.location.href = response.redirect;
        } else if (response.errors) {
          // Wrong card details: show them under each field
          for (const field in response.errors) {
            setFieldError(field, response.errors[field]);
          }
        } else {
          document.getElementById("failedText").textContent = response.message;
          openModal("failedModal");
        }
      }, wait);
    }
  };
  request.open("POST", "backend/paymentProcess.php", true);
  request.send(form);
}
