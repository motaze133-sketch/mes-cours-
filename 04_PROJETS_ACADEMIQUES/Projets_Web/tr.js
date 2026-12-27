// Utilities
const qs = (sel, parent = document) => parent.querySelector(sel);
const qsa = (sel, parent = document) => [...parent.querySelectorAll(sel)];

function setTodayMinDate(input) {
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, "0");
    const dd = String(today.getDate()).padStart(2, "0");
    input.min = `${yyyy}-${mm}-${dd}`;
}

function validateField(field) {
    const errorEl = field.parentElement.querySelector(".error");
    let msg = "";
    if (field.hasAttribute("required") && !field.value.trim()) {
        msg = "This field is required.";
    } else if (field.type === "email" && field.value) {
        const ok = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value);
        if (!ok) msg = "Enter a valid email.";
    } else if (field.type === "tel" && field.value) {
        const ok = /^[+0-9()\-\s]{7,}$/.test(field.value);
        if (!ok) msg = "Enter a valid phone number.";
    }
    errorEl.textContent = msg;
    field.setAttribute("aria-invalid", msg ? "true" : "false");
    return !msg;
}

function validateTime(field) {
    const val = field.value;
    const errorEl = field.parentElement.querySelector(".error");
    if (!val) return validateField(field);

    // Opening hours: 12:00–22:30
    const [h, m] = val.split(":").map(Number);
    const minutes = h * 60 + m;
    const open = 12 * 60;
    const close = 22 * 60 + 30;
    if (minutes < open || minutes > close) {
        errorEl.textContent = "Choose a time between 12:00 and 22:30.";
        field.setAttribute("aria-invalid", "true");
        return false;
    }
    errorEl.textContent = "";
    field.setAttribute("aria-invalid", "false");
    return true;
}

document.addEventListener("DOMContentLoaded", () => {
    // Year in footer
    qs("#year").textContent = new Date().getFullYear();

    // Date minimum = today
    const dateInput = qs("#date");
    if (dateInput) setTodayMinDate(dateInput);

    // Live validation
    qsa("input, select, textarea").forEach((field) => {
        field.addEventListener("blur", () => {
            if (field.id === "time") validateTime(field);
            else validateField(field);
        });
    });

    // Form submit
    const form = qs("#reservationForm");
    const msg = qs("#formMessage");

    form.addEventListener("submit", async (e) => {
        e.preventDefault();
        msg.textContent = "";

        const fields = qsa("#reservationForm input, #reservationForm select, #reservationForm textarea");
        const ok = fields.every((f) => (f.id === "time" ? validateTime(f) : validateField(f)));
        if (!ok) {
            msg.textContent = "Please fix the highlighted fields.";
            msg.style.color = "#ff6b6b";
            return;
        }

        const payload = {
            name: qs("#name").value.trim(),
            email: qs("#email").value.trim(),
            phone: qs("#phone").value.trim(),
            date: qs("#date").value,
            time: qs("#time").value,
            guests: qs("#guests").value,
            notes: qs("#notes").value.trim(),
        };

        // Simulate submit (replace with your backend endpoint)
        try {
            // Example: POST to /api/reservations
            // const res = await fetch("/api/reservations", {
            //   method: "POST",
            //   headers: { "Content-Type": "application/json" },
            //   body: JSON.stringify(payload),
            // });
            // if (!res.ok) throw new Error("Network error");

            await new Promise((r) => setTimeout(r, 600)); // fake delay
            form.reset();
            msg.textContent = "Reservation confirmed. Check your email for details.";
            msg.style.color = "#35c46a";
        } catch (err) {
            msg.textContent = "Something went wrong. Please try again.";
            msg.style.color = "#ff6b6b";
        }
    });
});