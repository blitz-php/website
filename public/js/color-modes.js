/*!
 * Color mode toggler for Bootstrap's docs (https://getbootstrap.com/)
 * Copyright 2011-2023 The Bootstrap Authors
 * Licensed under the Creative Commons Attribution 3.0 Unported License.
 */

(() => {
  'use strict'

  	const themes = ["light", "dark", "auto"];
  	const getStoredTheme = () => {
    	try {
            const theme = localStorage.getItem("theme");
            return themes.includes(theme) ? theme : null;
		} catch {
            return null;
		}
  	};
	const setStoredTheme = (theme) => {
		try {
			localStorage.setItem("theme", theme);
		} catch {
			// Storage can be blocked; the theme still applies for this page.
		}
	};
	const getPreferredTheme = () => {
		const storedTheme = getStoredTheme();
		if (storedTheme) return storedTheme;
		return "auto";
	};
	const resolveTheme = (theme) => {
		if (theme === "auto") {
			return window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
		}
		return theme;
	};
	const setTheme = (theme) => {
		const resolved = resolveTheme(theme);
		if (document.documentElement.getAttribute("data-bs-theme") !== resolved) {
			document.documentElement.setAttribute("data-bs-theme", resolved);
		}
	};

  	setTheme(getPreferredTheme());

	const showActiveTheme = (theme, focus = false) => {
		// Every theme toggle (default and compact) owns a menu of
		// [data-bs-theme-value] buttons, labelled by its trigger button.
		const menus = new Set();
		document.querySelectorAll("[data-bs-theme-value]").forEach((button) => {
			const menu = button.closest(".menu");
			if (menu) menus.add(menu);
		});

		menus.forEach((menu) => {
			const buttons = menu.querySelectorAll("[data-bs-theme-value]");
            const btnToActive = menu.querySelector(`[data-bs-theme-value="${theme}"]`);
            if (!btnToActive) return;

            buttons.forEach((element) => {
              	element.classList.remove("active");
              	element.setAttribute("aria-pressed", "false");
            });
            btnToActive.classList.add("active");
            btnToActive.setAttribute("aria-pressed", "true");

            const labelledby = menu.getAttribute("aria-labelledby");
            const themeSwitcher = labelledby ? document.getElementById(labelledby) : null;
            if (!themeSwitcher) return;

            const svgOfActiveBtn = btnToActive.querySelector("svg use")?.getAttribute("href");
            const activeThemeIcon = themeSwitcher.querySelector(".theme-icon-active use");
            if (svgOfActiveBtn && activeThemeIcon) {
              	activeThemeIcon.setAttribute("href", svgOfActiveBtn);
            }
            themeSwitcher.setAttribute("aria-label", `Toggle theme (${btnToActive.dataset.bsThemeValue})`);

            if (focus) themeSwitcher.focus();
		});
	};
	
	window.matchMedia("(prefers-color-scheme: dark)").addEventListener("change", () => {
		const storedTheme = getStoredTheme();
		if (storedTheme !== "light" && storedTheme !== "dark") {
			setTheme(getPreferredTheme());
		}
	});

	window.addEventListener("DOMContentLoaded", () => {
		showActiveTheme(getPreferredTheme());

		document.querySelectorAll("[data-bs-theme-value]").forEach((toggle) => {
			toggle.addEventListener("click", () => {
			const theme = toggle.getAttribute("data-bs-theme-value");
			setStoredTheme(theme);

			requestAnimationFrame(() => {
				setTheme(theme);
				showActiveTheme(theme);
			});
			});
		});
	});
})();
