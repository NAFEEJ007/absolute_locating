document.addEventListener("DOMContentLoaded", () => {
    
    // Function to attach listeners to router links
    const attachRouterLinks = () => {
        const links = document.querySelectorAll("a[data-link]");
        links.forEach(link => {
            link.addEventListener("click", e => {
                e.preventDefault();
                const path = link.getAttribute("href");
                if(window.location.pathname !== path) {
                    navigateTo(path);
                }
            });
        });
    };

    const updateActiveNav = (url) => {
        document.querySelectorAll('.navbar-nav .nav-item').forEach(item => {
            item.classList.remove('active');
        });
        const activeLink = document.querySelector(`.navbar-nav .nav-link[href="${url}"]`);
        if (activeLink && activeLink.closest('.nav-item')) {
            activeLink.closest('.nav-item').classList.add('active');
        }
    };

    const navigateTo = (url) => {
        history.pushState(null, null, url);
        renderPage(url);
    };

    const renderPage = async (url) => {
        const appRoot = document.getElementById("app-root");
        if(!appRoot) return;
        
        updateActiveNav(url);
        
        try {
            // we use the api.php endpoint to just get the component fragment
            const response = await fetch(`/api.php?page=${encodeURIComponent(url)}`);
            if(!response.ok) throw new Error("Network error");
            
            const html = await response.text();
            appRoot.innerHTML = html;
            
            // Re-attach listeners inside the new content if there are any data-links
            attachRouterLinks();
            
        } catch (error) {
            console.error("Routing error:", error);
            appRoot.innerHTML = "<div class='container py-5 text-center'><h1>Error loading page</h1></div>";
        }
    };

    // Handle back/forward buttons
    window.addEventListener("popstate", () => {
        renderPage(window.location.pathname);
    });

    // Initialize links on first load
    attachRouterLinks();
    updateActiveNav(window.location.pathname);
});
