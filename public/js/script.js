(() => {
  "use strict";

  const showNotice = (element, message, type = "error") => {
    if (!element) return;
    element.textContent = message;
    element.className = `notice show ${type}`;
  };

  const clearNotice = (element) => {
    if (!element) return;
    element.textContent = "";
    element.className = "notice";
  };

  const setFieldError = (field, message = "") => {
    const error = document.querySelector(`[data-error-for="${field.id}"]`);
    if (error) error.textContent = message;
    const wrap = field.closest(".input-wrap");
    if (wrap) wrap.classList.toggle("invalid", Boolean(message));
    field.setAttribute("aria-invalid", message ? "true" : "false");
  };

  const validEmail = (value) => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value.trim());

  document.querySelectorAll("[data-toggle]").forEach((button) => {
    button.addEventListener("click", () => {
      const input = document.getElementById(button.dataset.toggle);
      if (!input) return;
      const isPassword = input.type === "password";
      input.type = isPassword ? "text" : "password";
      button.textContent = isPassword ? "Ẩn" : "Hiện";
      button.setAttribute("aria-label", isPassword ? "Ẩn mật khẩu" : "Hiện mật khẩu");
    });
  });

  const loginForm = document.getElementById("login-form");
  if (loginForm) {
    const notice = document.getElementById("login-notice");
    const email = document.getElementById("login-email");
    const password = document.getElementById("login-password");

    loginForm.addEventListener("submit", (event) => {
      clearNotice(notice);
      let valid = true;

      if (!validEmail(email.value)) {
        setFieldError(email, "Vui lòng nhập địa chỉ email hợp lệ.");
        valid = false;
      } else setFieldError(email);

      if (!password.value) {
        setFieldError(password, "Vui lòng nhập mật khẩu.");
        valid = false;
      } else setFieldError(password);

      if (!valid) {
        event.preventDefault();
        showNotice(notice, "Vui lòng kiểm tra lại thông tin đăng nhập.");
      }
    });

    [email, password].forEach((field) => field.addEventListener("input", () => setFieldError(field)));
  }

  const forgotForm = document.getElementById("forgot-form");
  if (forgotForm) {
    const notice = document.getElementById("forgot-notice");
    const email = document.getElementById("forgot-email");

    forgotForm.addEventListener("submit", (event) => {
      event.preventDefault();
      clearNotice(notice);

      if (!validEmail(email.value)) {
        setFieldError(email, "Vui lòng nhập địa chỉ email hợp lệ.");
        showNotice(notice, "Vui lòng kiểm tra lại địa chỉ email.");
        return;
      }

      setFieldError(email);
      showNotice(notice, "Email hợp lệ. Chức năng gửi hướng dẫn khôi phục cần được kết nối với backend.", "info");
    });

    email.addEventListener("input", () => setFieldError(email));
  }

  const registerForm = document.getElementById("register-form");
  if (registerForm) {
    const notice = document.getElementById("register-notice");
    const name = document.getElementById("full-name");
    const email = document.getElementById("register-email");
    const password = document.getElementById("register-password");
    const confirm = document.getElementById("confirm-password");
    const terms = document.getElementById("terms");

    const updateRoleStyles = () => {
      document.querySelectorAll("[data-role-option]").forEach((option) => {
        const radio = option.querySelector('input[type="radio"]');
        option.classList.toggle("selected", Boolean(radio && radio.checked));
      });
    };
    document.querySelectorAll('input[name="role"]').forEach((radio) => radio.addEventListener("change", updateRoleStyles));

    registerForm.addEventListener("submit", (event) => {
      clearNotice(notice);
      let valid = true;

      if (name.value.trim().length < 2) {
        setFieldError(name, "Vui lòng nhập họ tên có ít nhất 2 ký tự.");
        valid = false;
      } else setFieldError(name);

      if (!validEmail(email.value)) {
        setFieldError(email, "Vui lòng nhập địa chỉ email hợp lệ.");
        valid = false;
      } else setFieldError(email);

      if (password.value.length < 8) {
        setFieldError(password, "Mật khẩu cần có ít nhất 8 ký tự.");
        valid = false;
      } else setFieldError(password);

      if (!confirm.value || confirm.value !== password.value) {
        setFieldError(confirm, "Mật khẩu xác nhận chưa khớp.");
        valid = false;
      } else setFieldError(confirm);

      const termsError = document.querySelector('[data-error-for="terms"]');
      if (!terms.checked) {
        if (termsError) termsError.textContent = "Bạn cần đồng ý với điều khoản để tiếp tục.";
        valid = false;
      } else if (termsError) termsError.textContent = "";

      if (!valid) {
        event.preventDefault();
        showNotice(notice, "Vui lòng kiểm tra các thông tin được đánh dấu.");
      }
    });

    [name, email, password, confirm].forEach((field) => {
      field.addEventListener("input", () => {
        setFieldError(field);
        if (field === password && confirm.value && confirm.value !== password.value) {
          setFieldError(confirm, "Mật khẩu xác nhận chưa khớp.");
        } else if (field === password && confirm.value === password.value) {
          setFieldError(confirm);
        }
      });
    });
    terms.addEventListener("change", () => {
      const termsError = document.querySelector('[data-error-for="terms"]');
      if (termsError) termsError.textContent = terms.checked ? "" : "Bạn cần đồng ý với điều khoản để tiếp tục.";
    });
  }
})();
