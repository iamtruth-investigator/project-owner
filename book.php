<?php // booking.php ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Complete Travel Booking</title>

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

<!-- CONTACT DETAILS -->
<div class="card">
  <h3>Contact Details</h3>
  <label>Name <input type="text" id="name" required></label>
  <label>Email <input type="email" id="email" required></label>
  <label>Phone <input type="text" id="phone"></label>
</div>

<!-- TRIP INFO -->
<div class="card">
  <h3>Trip Info</h3>

  <div class="inline">
    <div><label>From <input type="text" id="fromLoc"></label></div>
    <div><label>To <input type="text" id="toLoc"></label></div>
  </div>

  <div class="inline">
    <div><label>Start Date <input type="date" id="startDate"></label></div>
    <div><label>End Date <input type="date" id="endDate"></label></div>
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

  <button id="payBtn">Pay & Confirm</button>
</div>


<!-- JAVASCRIPT LOGIC -->
<script>

// Show/Hide service sections
function toggle(id, box){
  const checkbox = document.getElementById(id);
  const divBox = document.getElementById(box);

  if(checkbox && divBox){
    divBox.style.display = checkbox.checked ? "block" : "none";
  }
}

document.getElementById("svcHotel").onchange = () => toggle("svcHotel", "hotelOptions");
document.getElementById("svcFlight").onchange = () => toggle("svcFlight", "flightOptions");
document.getElementById("svcGuide").onchange = () => toggle("svcGuide", "guideOptions");
document.getElementById("svcTransport").onchange = () => toggle("svcTransport", "transportOptions");


// Price Calculation
function calculateTotal(){
  let total = 0;

  if(document.getElementById("svcHotel").checked){
    total += Number(document.getElementById("hotelNights").value) *
             Number(document.getElementById("priceNight").value);
  }

  if(document.getElementById("svcFlight").checked){
    let base = Number(document.getElementById("flightBase").value);
    let cls = document.getElementById("flightClass").value;

    let multiplier = (cls === "premium") ? 1.4 : (cls === "business") ? 2.2 : 1;
    total += Math.round(base * multiplier);
  }

  if(document.getElementById("svcGuide").checked){
    total += Number(document.getElementById("guideDays").value) *
             Number(document.getElementById("guideRate").value);
  }

  if(document.getElementById("svcTransport").checked){
    total += Number(document.getElementById("transportPrice").value);
  }

  document.getElementById("estimatedTotal").innerText = total;
  return total;
}

document.querySelectorAll("input,select").forEach(el=>{
  el.addEventListener("input", calculateTotal);
  el.addEventListener("change", calculateTotal);
});

calculateTotal();


// TEMP PAYMENT BUTTON — Only displays total for now
document.getElementById("payBtn").onclick = ()=>{
  alert("Total Amount = ₹" + calculateTotal());
};

</script>

</body>
</html>
