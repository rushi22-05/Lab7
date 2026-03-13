<footer class="mt-5 text-center border-top pt-3">
            <p>&copy; 2026 Saurav Bhardwaj. All rights reserved.</p>
        </footer>
    </div>
    <script>
        const htmlElement = document.documentElement;
        const darkBtn = document.querySelector('.btn-secondary');
        const lightBtn = document.querySelector('.btn-light');

        darkBtn.addEventListener('click', () => {
            htmlElement.setAttribute('data-bs-theme', 'dark');
            document.body.className = 'bg-dark text-white p-5';
        });

        lightBtn.addEventListener('click', () => {
            htmlElement.setAttribute('data-bs-theme', 'light');
            document.body.className = 'bg-light text-dark p-5';
        });
    </script>
</body>
</html>