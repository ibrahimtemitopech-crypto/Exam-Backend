
//Detect whether its delivery or collection//
const type = new URLSearchParams(window.location.search).get('type');

const deliverySection = document.getElementById("deliverySection");
const collectionSection = document.getElementById("collectionSection");

if (type === "collection") {
    deliverySection.style.display = "none";
    collectionSection.style.display = "block";
} else {
    deliverySection.style.display = "block";
    collectionSection.style.display = "none";
}

// Load cart items// 
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// DOM elements
const summaryItems = document.getElementById("summaryItems");
const subtotalEl = document.getElementById("subtotal");
const deliveryCostEl = document.getElementById("deliveryCost");
const totalEl = document.getElementById("total");

//Render cart items// 
function renderCart() {
    summaryItems.innerHTML = "";
    let subtotal = 0;

    cart.forEach(item => {
        const lineTotal = item.price * item.qty;
        subtotal += lineTotal;

        const div = document.createElement("div");
        div.classList.add("summary-row");
        div.innerHTML = `
            <span>${item.name} (${item.qty} × £${item.price.toFixed(2)})</span>
            <span>£${lineTotal.toFixed(2)}</span>
        `;
        summaryItems.appendChild(div);
    });

    subtotalEl.textContent = "£" + subtotal.toFixed(2);

    // Delivery cost logic
    let deliveryCost = 0;

    if (type === "delivery") {
        if (subtotal >= 20) {
            deliveryCost = 0;
            deliveryCostEl.textContent = "Free";
        } else {
            deliveryCost = 4.99;
            deliveryCostEl.textContent = "£4.99";
        }
    } else {
        deliveryCostEl.textContent = "£0.00";
    }

    const total = subtotal + deliveryCost;
    totalEl.textContent = "£" + total.toFixed(2);
}

renderCart();

//Loyalty point

// Inserts cart items into the summary
document.addEventListener("DOMContentLoaded", () => {
    const summary = document.getElementById("summaryItems");
    const cart = JSON.parse(localStorage.getItem("cart") || "[]");

    summary.innerHTML = "";

    cart.forEach(item => {
        summary.innerHTML += `
            <div class="summary-item">
                <span>${item.name} x ${item.quantity}</span>
                <span>£${(item.price * item.quantity).toFixed(2)}</span>
            </div>
        `;
    });
});

// Loyalty discount calculation
const pointsInput = document.getElementById("pointsUsed");
const discountDisplay = document.getElementById("discountDisplay");
const finalTotalDisplay = document.getElementById("finalTotal");

if (pointsInput) {
    pointsInput.addEventListener("input", () => {
        const points = parseInt(pointsInput.value) || 0;
        const discount = points * 0.10;

        const subtotal = parseFloat(document.getElementById("subtotal").innerText.replace("£", ""));
        const delivery = parseFloat(document.getElementById("deliveryCost").innerText.replace("£", "")) || 0;

        const finalTotal = Math.max(0, subtotal + delivery - discount);

        discountDisplay.innerText = "£" + discount.toFixed(2);
        finalTotalDisplay.innerText = "£" + finalTotal.toFixed(2);
    });
}

// Handle payment and send data to the backend
document.getElementById("payNow").addEventListener("click", () => {
    const formData = new FormData();

    formData.append("email", document.getElementById("email").value);
    formData.append("type", document.getElementById("deliverySection").style.display !== "none" ? "delivery" : "collection");

    const deliveryCost = document.getElementById("deliveryCost").innerText.replace("£", "");
    formData.append("delivery_cost", parseFloat(deliveryCost) || 0);

    const pointsUsed = pointsInput ? parseInt(pointsInput.value) : 0;
    formData.append("points_used", pointsUsed);

    fetch("process_order.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.status === "success") {
            window.location.href = "order_success.php?id=" + data.order_id;
        } else {
            alert("Payment failed: " + data.message);
        }
    });
});


