        // أنيميشن لقلب المفضلة
        function toggleHeart(element) {
            const icon = element.querySelector('i');
            element.style.transform = 'scale(0.8)';
            setTimeout(() => element.style.transform = 'scale(1.1)', 150);
            setTimeout(() => element.style.transform = 'scale(1)', 300);

            if (icon.classList.contains('far')) {
                icon.classList.remove('far');
                icon.classList.add('fas');
                icon.style.color = '#dc3545';
            } else {
                icon.classList.remove('fas');
                icon.classList.add('far');
                icon.style.color = '#6c757d';
            }
        }

        // أنيميشن ظهور العناصر عند التمرير
        document.addEventListener("DOMContentLoaded", function() {
            const elements = document.querySelectorAll('.animate-on-scroll');
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry, index) => {
                    if (entry.isIntersecting) {
                        setTimeout(() => { entry.target.classList.add('show'); }, index * 100); 
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: "0px 0px -50px 0px" });

            elements.forEach(el => observer.observe(el));
        });

        // تأثير تصغير حجم النافبار السفلي
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.style.paddingTop = '0px';
                navbar.style.paddingBottom = '0px';
            } else {
                navbar.style.paddingTop = '8px';
                navbar.style.paddingBottom = '8px';
            }
        });
