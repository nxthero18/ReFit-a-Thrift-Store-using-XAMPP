// Main JavaScript file for ReFit Thrift Store

document.addEventListener("DOMContentLoaded", () => {
  // Mobile navigation toggle
  const navToggle = document.querySelector(".nav-toggle");
  const navMenu = document.querySelector(".nav-menu");

  if (navToggle && navMenu) {
    navToggle.addEventListener("click", () => {
      navMenu.classList.toggle("active");
    });
  }

  // Search and filter functionality
  initializeSearch();

  // Cart functionality
  initializeCart();

  // Form validation
  initializeFormValidation();

  // Update cart count on page load
  updateCartCount();

  // Add fade-in animation to elements
  const elements = document.querySelectorAll(
    ".product-card, .cart-item, .admin-section"
  );
  elements.forEach((el, index) => {
    setTimeout(() => {
      el.classList.add("fade-in");
    }, index * 100);
  });

  // Close modal when clicking outside
  const logoutModal = document.getElementById("logoutModal");
  if (logoutModal) {
    logoutModal.addEventListener("click", (e) => {
      if (e.target === logoutModal) {
        hideLogoutModal();
      }
    });
  }
});

// Logout Modal Functions
function showLogoutModal() {
  const modal = document.getElementById("logoutModal");
  if (modal) {
    modal.classList.add("show");
    modal.style.display = "flex";
    document.body.style.overflow = "hidden"; // Prevent background scrolling
  }
}

function hideLogoutModal() {
  const modal = document.getElementById("logoutModal");
  if (modal) {
    modal.classList.remove("show");
    modal.style.display = "none";
    document.body.style.overflow = "auto"; // Restore scrolling
  }
}

function confirmLogout() {
  window.location.href = "../public/logout.php";
}

// Search and Filter Functions
function initializeSearch() {
  const searchForm = document.getElementById("searchForm");

  if (searchForm) {
    const searchInput = document.getElementById("searchInput");
    const categoryFilter = document.getElementById("categoryFilter");
    const minPriceFilter = document.getElementById("minPrice");
    const maxPriceFilter = document.getElementById("maxPrice");
    const sizeFilter = document.getElementById("sizeFilter");
    const sortFilter = document.getElementById("sortFilter");

    // Real-time search with debouncing
    let searchTimeout;

    function performSearch() {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        const formData = new FormData(searchForm);

        fetch("./ajax/search_products.php", {
          method: "POST",
          body: formData,
        })
          .then((response) => response.json())
          .then((data) => {
            updateProductGrid(data.products);
          })
          .catch((error) => {
            console.error("Search error:", error);
          });
      }, 300);
    }

    // Add event listeners for real-time search
    if (searchInput) searchInput.addEventListener("input", performSearch);
    if (categoryFilter)
      categoryFilter.addEventListener("change", performSearch);
    if (minPriceFilter) minPriceFilter.addEventListener("input", performSearch);
    if (maxPriceFilter) maxPriceFilter.addEventListener("input", performSearch);
    if (sizeFilter) sizeFilter.addEventListener("change", performSearch);
    if (sortFilter) sortFilter.addEventListener("change", performSearch);
  }
}

function updateProductGrid(products) {
  const productsGrid = document.querySelector(".products-grid");
  if (!productsGrid) return;

  productsGrid.innerHTML = "";

  if (products.length === 0) {
    productsGrid.innerHTML =
      '<div class="text-center" style="grid-column: 1/-1;"><p>No products found matching your criteria.</p></div>';
    return;
  }

  products.forEach((product) => {
    const productCard = createProductCard(product);
    productsGrid.appendChild(productCard);
  });
}

function createProductCard(product) {
  const card = document.createElement("div");
  card.className = "product-card fade-in";

  const conditionClass = `condition-${product.condition_status.toLowerCase()}`;

  // Handle image path
  let imageSrc = `/placeholder.svg?height=250&width=280&text=${encodeURIComponent(
    product.name
  )}`;
  if (product.image_path) {
    if (product.image_path.includes("/placeholder.svg")) {
      imageSrc = product.image_path;
    } else if (product.image_path.startsWith("../uploads/")) {
      imageSrc = product.image_path;
    } else if (product.image_path.startsWith("/uploads/")) {
      imageSrc = ".." + product.image_path;
    }
  }

  card.innerHTML = `
        <div class="product-image">
            <img src="${imageSrc}" alt="${
    product.name
  }" style="width:100%;height:100%;object-fit:cover;">
        </div>
        <div class="product-info">
            <h3>${product.name}</h3>
            <div class="product-price">$${Number.parseFloat(
              product.price
            ).toFixed(2)}</div>
            <div class="product-details">
                <span>Size: ${product.size}</span> | 
                <span>Brand: ${product.brand}</span>
            </div>
            <div class="product-condition ${conditionClass}">
                ${product.condition_status}
            </div>
            <div style="display: flex; gap: 0.5rem;">
                <a href="./product_detail.php?id=${
                  product.product_id
                }" class="btn" style="flex: 1; text-align: center;">View Details</a>
                <button onclick="addToCart(${
                  product.product_id
                })" class="btn btn-secondary">
                    <i class="fas fa-cart-plus"></i>
                </button>
            </div>
        </div>
    `;

  return card;
}

// Cart Functions
function initializeCart() {
  // Quantity input changes
  const quantityInputs = document.querySelectorAll(".quantity-input");
  quantityInputs.forEach((input) => {
    input.addEventListener("change", function () {
      const form = this.closest("form");
      if (form) {
        form.submit();
      }
    });
  });
}

function addToCart(productId, quantity = 1) {
  console.log("Adding to cart:", productId, quantity);

  const formData = new FormData();
  formData.append("product_id", productId);
  formData.append("quantity", quantity);

  // Show loading state
  const buttons = document.querySelectorAll(`button[onclick*="${productId}"]`);
  buttons.forEach((btn) => {
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
  });

  fetch("./ajax/add_to_cart.php", {
    method: "POST",
    body: formData,
  })
    .then((response) => {
      console.log("Response status:", response.status);
      return response.text();
    })
    .then((text) => {
      console.log("Response text:", text);
      try {
        const data = JSON.parse(text);
        if (data.success) {
          showNotification(data.message || "Product added to cart!", "success");
          updateCartCount();
        } else {
          showNotification(data.message || "Error adding to cart", "error");
          if (data.message && data.message.includes("login")) {
            setTimeout(() => {
              window.location.href = "./login.php";
            }, 1500);
          }
        }
      } catch (e) {
        console.error("JSON parse error:", e);
        console.error("Response was:", text);
        showNotification("Error adding to cart", "error");
      }
    })
    .catch((error) => {
      console.error("Cart error:", error);
      showNotification("Error adding to cart", "error");
    })
    .finally(() => {
      // Restore button state
      buttons.forEach((btn) => {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-cart-plus"></i>';
      });
    });
}

function updateCartCount() {
  fetch("./ajax/get_cart_count.php")
    .then((response) => response.json())
    .then((data) => {
      const cartLink = document.getElementById("cart-link");
      if (cartLink && data.count > 0) {
        cartLink.innerHTML = `<i class="fas fa-shopping-cart"></i> Cart (${data.count})`;
      }
    })
    .catch((error) => {
      console.error("Cart count error:", error);
    });
}

// Form Validation
function initializeFormValidation() {
  const forms = document.querySelectorAll("form[data-validate]");

  forms.forEach((form) => {
    form.addEventListener("submit", function (e) {
      if (!validateForm(this)) {
        e.preventDefault();
      }
    });

    // Real-time validation
    const inputs = form.querySelectorAll("input, select, textarea");
    inputs.forEach((input) => {
      input.addEventListener("blur", function () {
        validateField(this);
      });
    });
  });
}

function validateForm(form) {
  let isValid = true;
  const inputs = form.querySelectorAll(
    "input[required], select[required], textarea[required]"
  );

  inputs.forEach((input) => {
    if (!validateField(input)) {
      isValid = false;
    }
  });

  return isValid;
}

function validateField(field) {
  const value = field.value.trim();
  const type = field.type;
  const required = field.hasAttribute("required");
  let isValid = true;
  let message = "";

  // Clear previous errors
  clearFieldError(field);

  // Required validation
  if (required && !value) {
    isValid = false;
    message = "This field is required";
  }

  // Email validation
  else if (type === "email" && value) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(value)) {
      isValid = false;
      message = "Please enter a valid email address";
    }
  }

  // Password validation
  else if (field.name === "password" && value) {
    if (value.length < 6) {
      isValid = false;
      message = "Password must be at least 6 characters long";
    }
  }

  // Confirm password validation
  else if (field.name === "confirm_password" && value) {
    const passwordField = document.querySelector('input[name="password"]');
    if (passwordField && value !== passwordField.value) {
      isValid = false;
      message = "Passwords do not match";
    }
  }

  if (!isValid) {
    showFieldError(field, message);
  }

  return isValid;
}

function showFieldError(field, message) {
  field.style.borderColor = "#e74c3c";

  let errorDiv = field.parentNode.querySelector(".error");
  if (!errorDiv) {
    errorDiv = document.createElement("div");
    errorDiv.className = "error";
    field.parentNode.appendChild(errorDiv);
  }
  errorDiv.textContent = message;
}

function clearFieldError(field) {
  field.style.borderColor = "";
  const errorDiv = field.parentNode.querySelector(".error");
  if (errorDiv) {
    errorDiv.remove();
  }
}

// Notification System
function showNotification(message, type = "info") {
  const notification = document.createElement("div");
  notification.className = `notification notification-${type}`;
  notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: 5px;
        color: white;
        z-index: 10000;
        animation: slideIn 0.3s ease-out;
        max-width: 300px;
    `;

  switch (type) {
    case "success":
      notification.style.backgroundColor = "#27ae60";
      break;
    case "error":
      notification.style.backgroundColor = "#e74c3c";
      break;
    case "warning":
      notification.style.backgroundColor = "#f39c12";
      break;
    default:
      notification.style.backgroundColor = "#3498db";
  }

  notification.textContent = message;
  document.body.appendChild(notification);

  setTimeout(() => {
    notification.style.animation = "slideOut 0.3s ease-out";
    setTimeout(() => {
      if (notification.parentNode) {
        notification.parentNode.removeChild(notification);
      }
    }, 300);
  }, 3000);
}

// Add CSS animations
const style = document.createElement("style");
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);
