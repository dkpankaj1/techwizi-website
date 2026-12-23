/* ------------------------------------------------------------------
 * Site configuration - single source of truth for business contact data
 * (TASK-016, REQ-117). Placeholder values per OQ-05; replace with the
 * real NAP, email and social URLs before production (TASK-022).
 *
 * Pages declare hooks (data-site / data-site-social) and main.js fills
 * them from this object, so an update here changes every page.
 * ------------------------------------------------------------------ */
window.wiziConfig = {
    brand: "Wizi",
    address: {
        line1: "Telganwa, Hata-Piprich Road",
        line2: "Kushinagar, Uttar Pradesh 274149",
    },
    phone: {
        display: "+91-9919823355",
        href: "tel:+919919823355",
    },
    email: {
        display: "techwiziofficial@gmail.com",
        href: "mailto:techwiziofficial@gmail.com",
    },
    whatsapp: "https://wa.me/919919823355",
    hours: "Mon-Fri, 9:00-18:00",
    mapsUrl:
        "https://www.google.com/maps/dir/?api=1&destination=Telganwa+Hata-Piprich+Road+Kushinagar+Uttar+Pradesh+274149",
    socials: {
        facebook: { name: "Facebook", url: "https://www.facebook.com/" },
        instagram: { name: "Instagram", url: "https://www.instagram.com/" },
        linkedin: { name: "LinkedIn", url: "https://www.linkedin.com/" },
    },
};
