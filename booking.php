<?php
// booking.php
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Complete Travel Booking</title>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<style>
body { font-family: Arial, sans-serif; max-width:900px; margin:20px auto; padding:10px; }
.card { border:1px solid #ddd; padding:16px; margin-bottom:12px; border-radius:8px; }
label { display:block; margin-top:8px; }
input, select { width:100%; padding:8px; margin-top:4px; box-sizing:border-box; }
.inline { display:flex; gap:12px; }
.inline > * { flex:1; }
.total { font-weight:700; font-size:1.2rem; margin-top:12px; }
button { padding:10px 16px; font-size:16px; cursor:pointer; border-radius:6px; }
</style>

</head>
<body>

<h1>Book Your Trip — Hotel · Flight · Travel · Guide</h1>

<form method="POST" action="save_booking.php">

<!-- CONTACT DETAILS -->
<div class="card">
<h3>Contact Details</h3>
<label>Name <input type="text" name="name" id="name" required></label>
<label>Email <input type="email" name="email" id="email" required></label>
<label>Phone <input type="text" name="phone" id="phone"></label>
</div>

<!-- TRIP INFO -->
<div class="card">
<h3>Trip Info</h3>

<div class="inline">
  <div><label>From <input type="text" name="fromLoc" id="fromLoc" required></label></div>
  <div><label>To <input type="text" name="toLoc" id="toLoc" required></label></div>
</div>

<div class="inline">
  <div><label>Start Date <input type="date" name="startDate" id="startDate" required></label></div>
  <div><label>End Date <input type="date" name="endDate" id="endDate"></label></div>
</div>
</div>

<!-- SERVICES -->
<div class="card">
<h3>Services</h3>

<label><input type="checkbox" id="svcHotel"> Hotel Booking</label>
<div id="hotelOptions" style="display:none; margin-left:18px;">
  <label>Hotel Name <input type="text" id="hotelName"></label>
  <label>Nights <input type="number" id="hotelNights" value="1"></label>
  <label>Price/night ₹ <input type="number" id="priceNight" value="2000"></label>
</div>

<label><input type="checkbox" id="svcFlight"> Flight Booking</label>
<div id="flightOptions" style="display:none; margin-left:18px;">
  <label>Class
    <select id="flightClass">
      <option value="economy">Economy</option>
      <option value="premium">Premium</option>
      <option value="business">Business</option>
    </select>
  </label>
  <label>Base Price ₹ <input type="number" id="flightBase" value="5000"></label>
</div>

<label><input type="checkbox" id="svcGuide"> Local Guide</label>
<div id="guideOptions" style="display:none; margin-left:18px;">
  <label>Days <input type="number" id="guideDays" value="1"></label>
  <label>Rate/day ₹ <input type="number" id="guideRate" value="800"></label>
</div>

<label><input type="checkbox" id="svcTransport"> Transport</label>
<div id="transportOptions" style="display:none; margin-left:18px;">
  <label>Type
    <select id="transportType">
      <option value="sedan">Sedan</option>
      <option value="suv">SUV</option>
      <option value="minibus">Mini Bus</option>
    </select>
  </label>
  <label>Price ₹ <input type="number" id="transportPrice" value="1500"></label>
</div>

<div class="total">Estimated Total: ₹ <span id="estimatedTotal">0</span></div>
<input type="hidden" name="total" id="total" value="0">

<button type="submit" id="payBtn" onclick="document.getElementById('total').value = calculateTotal()">Pay & Confirm</button>
</div>

</form>

<script>
// ----------------------------
// SHOW / HIDE OPTIONS
// ----------------------------
function toggle(id, section){
  document.getElementById(section).style.display =
      document.getElementById(id).checked ? "block" : "none";
}

["svcHotel","svcFlight","svcGuide","svcTransport"].forEach(id =>
  document.getElementById(id).addEventListener("change",
    () => toggle(id, id + "Options")
  )
);

// ----------------------------
// CALCULATE TOTAL
// ----------------------------
function calculateTotal(){
  let t = 0;

  if (document.getElementById("svcHotel").checked){
    t += Number(document.getElementById("hotelNights").value) *
         Number(document.getElementById("priceNight").value);
  }

  if (document.getElementById("svcFlight").checked){
    let base = Number(document.getElementById("flightBase").value);
    let cls = document.getElementById("flightClass").value;

    let multi = (cls === "premium") ? 1.4 :
                (cls === "business") ? 2.2 : 1;

    t += Math.round(base * multi);
  }

  if (document.getElementById("svcGuide").checked){
    t += Number(document.getElementById("guideDays").value) *
         Number(document.getElementById("guideRate").value);
  }

  if (document.getElementById("svcTransport").checked){
    t += Number(document.getElementById("transportPrice").value);
  }

  document.getElementById("estimatedTotal").innerText = t;
  document.getElementById("total").value = t;
  return t;
}

document.querySelectorAll("input, select").forEach(el => {
  el.addEventListener("input", calculateTotal);
  el.addEventListener("change", calculateTotal);
});

calculateTotal();

// ----------------------------
// PAY BUTTON CLICK
// ----------------------------
document.getElementById("payBtn").onclick = async () => {

  const nameVal = document.getElementById("name").value.trim();
  const emailVal = document.getElementById("email").value.trim();
  const phoneVal = document.getElementById("phone").value.trim();
  const fromVal = document.getElementById("fromLoc").value.trim();
  const toVal = document.getElementById("toLoc").value.trim();
  const startVal = document.getElementById("startDate").value;
  const endVal = document.getElementById("endDate").value;

  if(!nameVal || !emailVal || !fromVal || !toVal || !startVal){
    alert("Please fill all required fields.");
    return;
  }

  const total = calculateTotal();

  // Step 1 — SAVE BOOKING
  let saveRes = await fetch("save_booking.php", {
    method: "POST",
    headers: {"Content-Type":"application/json"},
    body: JSON.stringify({
      name: nameVal,
      email: emailVal,
      phone: phoneVal,
      fromLoc: fromVal,
      toLoc: toVal,
      startDate: startVal,
      endDate: endVal,
      total: total
    })
  });

  saveRes = await saveRes.json();

  if(!saveRes.success){
    alert("Booking failed: " + saveRes.error);
    return;
  }

  const bookingID = saveRes.booking_id;
  alert("Booking saved! ID = " + bookingID);

  window.location = "payment.html?amount=" + total + "&id=" + bookingID;
};
</script>

</body>
</html>
