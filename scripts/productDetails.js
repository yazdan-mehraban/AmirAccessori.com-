
// PRODUCT OPTION SELECTION (color / nicotine / resistance)
(function initProductOptions() {
    const wrap = document.querySelector(".product-option-wrap");
    const optionButtons = document.querySelectorAll(".option-select-btn");
    const selectedLabel = document.querySelector(".option-selected-label");
    const selectedInput = document.getElementById("selectedChoice");
    const formChoice = document.getElementById("formChoice");
    const optionError = document.getElementById("option-error");
    const addToCartForm = document.getElementById("add-to-cart-form");
    const qtyInput = document.getElementById("customInput");
    const tedadInput = document.getElementById("tedad");

    function setChoice(value, label) {
        if (selectedInput) selectedInput.value = value;
        if (formChoice) formChoice.value = value;
        if (selectedLabel) selectedLabel.textContent = label;
        if (optionError) {
            optionError.classList.add("hidden");
            optionError.textContent = "";
        }
    }

    function markSelected(button) {
        optionButtons.forEach((btn) => {
            const isColor = btn.classList.contains("color-select-btn");
            if (isColor) {
                btn.classList.remove("ring-4", "ring-blue-400");
                btn.classList.add("ring-1", "ring-gray-400");
            } else {
                btn.classList.remove("bg-blue-500", "text-white", "border-blue-500");
                btn.classList.add("border-gray-300", "dark:border-gray-600", "text-gray-700", "dark:text-gray-200");
            }
        });

        const isColor = button.classList.contains("color-select-btn");
        if (isColor) {
            button.classList.remove("ring-1", "ring-gray-400");
            button.classList.add("ring-4", "ring-blue-400");
        } else {
            button.classList.remove("border-gray-300", "dark:border-gray-600", "text-gray-700", "dark:text-gray-200");
            button.classList.add("bg-blue-500", "text-white", "border-blue-500");
        }
    }

    optionButtons.forEach((button) => {
        button.addEventListener("click", () => {
            markSelected(button);
            setChoice(button.dataset.optionValue || "", button.dataset.optionLabel || "");
        });
    });

    // Auto-select when only one option exists
    if (optionButtons.length === 1) {
        optionButtons[0].click();
    }

    function syncQty() {
        if (!qtyInput || !tedadInput) return;
        let quantity = parseInt(qtyInput.value, 10) || 1;
        if (quantity < 1) quantity = 1;
        if (quantity > 20) quantity = 20;
        qtyInput.value = quantity;
        tedadInput.value = quantity;
    }

    if (addToCartForm) {
        addToCartForm.addEventListener("submit", (event) => {
            event.preventDefault();
            syncQty();

            const choiceValue = (formChoice && formChoice.value) || (selectedInput && selectedInput.value) || "";
            if (wrap && wrap.dataset.optionRequired === "1" && !choiceValue) {
                const message = wrap.dataset.requiredMessage || "لطفاً گزینه محصول را انتخاب کنید";
                if (optionError) {
                    optionError.textContent = message;
                    optionError.classList.remove("hidden");
                } else if (typeof storeNotify === "function") {
                    storeNotify(message, "warning");
                } else if (typeof Swal !== "undefined") {
                    Swal.fire({ icon: "warning", title: message, confirmButtonText: "باشه" });
                } else {
                    alert(message);
                }
                return;
            }

            const productId = (document.getElementById("product_id") || {}).value || "";
            const type = (document.getElementById("type") || {}).value || "";
            const tedad = (tedadInput && tedadInput.value) || "1";
            const submitBtn = document.getElementById("add-to-cart");
            if (submitBtn) submitBtn.disabled = true;

            if (typeof storeAddToCart === "function") {
                storeAddToCart({ productId, type, tedad, choice: choiceValue }, function () {
                    if (submitBtn && !submitBtn.hasAttribute("data-keep-disabled")) {
                        submitBtn.disabled = false;
                    }
                });
            } else {
                // Fallback for environments without header helpers
                addToCartForm.submit();
            }
        });
    }

    if (qtyInput) {
        qtyInput.addEventListener("input", syncQty);
        syncQty();
    }
})();



// TEXT SLIDER 
document.addEventListener("DOMContentLoaded", () => {
    const texts = [
        { text: "🔥 ۱۰۰۰+ فروش در هفته گذشته", color: "text-red-500" },
        { text: "💯 ۵۰۰+ نفر بیش از ۲ بار این کالا را خریده‌اند", color: "text-green-600" },
        { text: "🛒 در سبد خرید ۱۰۰۰+ نفر", color: "text-blue-600" }
    ];

    let index = 0;
    const slider = document.getElementById("slider-text");
    if (!slider) return;

    setInterval(() => {
        index = (index + 1) % texts.length;
        slider.classList.add("opacity-0");

        setTimeout(() => {
            slider.innerHTML = `<p class="${texts[index].color}">${texts[index].text}</p>`;
            slider.classList.remove("opacity-0");
        }, 300);
    }, 3000);
});



// CHANGE TAB 
document.addEventListener("DOMContentLoaded", () => {
    const buttonsTab = document.querySelectorAll(".tab-btn");
    const contents = document.querySelectorAll(".tab-content");

    buttonsTab.forEach((btn) => {
        btn.addEventListener("click", () => {
            const target = btn.getAttribute("data-target");

            buttonsTab.forEach((b) => {
                b.classList.remove("text-blue-500");
                b.classList.add("text-gray-500", "dark:text-gray-300");
            });
            btn.classList.remove("text-gray-500", "dark:text-gray-300");
            btn.classList.add("text-blue-500");

            contents.forEach((content) => {
                if (content.classList.contains(target)) {
                    content.classList.remove("hidden");
                    content.classList.add("block");
                } else {
                    content.classList.remove("block");
                    content.classList.add("hidden");
                }
            });
        });
    });
});




// SHOW MORE COMMENTS
const moreCommentBtn = document.querySelector('.more-comment-btn');
const moreCommentText = document.querySelector('.more-comment-text');
const moreCommentIcon = document.querySelector('.more-comment-icon');
const hiddenCommentItems = document.querySelectorAll('.hidden-comment-item');

if (moreCommentBtn) {
    moreCommentBtn.addEventListener('click', () => {
        hiddenCommentItems.forEach(item => {
            item.classList.toggle('hidden');
            item.classList.toggle('block');
        });

        if (moreCommentText.innerHTML === 'مشاهده بیشتر') {
            moreCommentText.innerHTML = 'مشاهده کمتر';
        } else {
            moreCommentText.innerHTML = 'مشاهده بیشتر';
        }

        moreCommentIcon.classList.toggle('rotate-180');
    });
}




// PRODUCT SLIDER

const openSliderModals = document.querySelectorAll('.open-sliderModal')
const sliderModal = document.querySelector('.slider-modal')
const overlayProductPage = document.querySelector('.overlay')
const closeSliderModal = document.querySelector('.close-sliderModal')

openSliderModals.forEach(el => {
    el.addEventListener('click', () => {
        if (!sliderModal || !overlayProductPage) return;
        sliderModal.classList.add('active')
        overlayProductPage.classList.add('active')
    })
})

if (overlayProductPage) {
    overlayProductPage.addEventListener('click', () => {
        overlayProductPage.classList.remove('active')
        if (sliderModal) sliderModal.classList.remove('active')
    })
}

if (closeSliderModal) {
    closeSliderModal.addEventListener('click', () => {
        if (sliderModal) sliderModal.classList.remove('active')
        if (overlayProductPage) overlayProductPage.classList.remove('active')
    })
}
