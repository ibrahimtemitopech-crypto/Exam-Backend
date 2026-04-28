//OPENS MODAL WHEN "VIEW PRODUCTS" BUTTON IS CLICKED//


document.querySelectorAll(".view-products-btn").forEach(btn => {
    btn.addEventListener("click", () => {

        // Get the producer slug from the button
        const producer = btn.dataset.producer;

        // Convert slug to readable name
        
        const readableName = producer
            .replace(/-/g, " ")
            .replace(/\b\w/g, c => c.toUpperCase());

        // Set modal title
        document.getElementById("modalProducerName").textContent = readableName;

        // Load products into the modal
        loadProducerProducts(producer);

        // Show the modal
        document.getElementById("producerModal").style.display = "flex";
    });
});



// Closing the Modal// 

document.querySelector(".close-modal").addEventListener("click", () => {
    document.getElementById("producerModal").style.display = "none";
});




// LOADS the PRODUCTS FROM shop.php INTO MODAL// 


function loadProducerProducts(producerSlug) {

    const modalGrid = document.getElementById("modalProducts");
    modalGrid.innerHTML = ""; // Clear previous results

    // Fetches the shop page HTML
    fetch("shop.php")
        .then(res => res.text())
        .then(html => {

            // Parses the HTML into a DOM object
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, "text/html");

            // Selects only products that match the producer
            const products = doc.querySelectorAll(
                `.product-card[data-producer="${producerSlug}"]`
            );

            // Clone each product card into the modal
            products.forEach(prod => {
                const clone = prod.cloneNode(true);

                // Ensures "Add to Cart" buttons still work
                const addBtn = clone.querySelector(".add-to-cart-btn");
                if (addBtn) {
                    addBtn.addEventListener("click", () => {
                        // Trigger the existing cart system
                        const name = clone.dataset.name;
                        const price = clone.dataset.price;
                        addToCart(name, price);
                    });
                }

                modalGrid.appendChild(clone);
            });
        });
}
