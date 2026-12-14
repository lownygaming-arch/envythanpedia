document.addEventListener('DOMContentLoaded', function () {

    // =========================================
    // 1. ANIMASI NAVIGASI
    // =========================================

    const navigationWrapper = document.querySelector('.navigation-wrapper');

    if (navigationWrapper) {

        const navigationLinks = navigationWrapper.querySelectorAll('a');

        const indicator = document.createElement('span');
        indicator.className = 'nav-indicator';
        navigationWrapper.appendChild(indicator);

        function moveIndicator(activeLink) {

            if (!activeLink) return;

            indicator.style.width = activeLink.offsetWidth + 'px';
            indicator.style.transform = `translateX(${activeLink.offsetLeft}px)`;

        }

        navigationLinks.forEach(function (link) {

            link.addEventListener('click', function () {

                navigationLinks.forEach(function (item) {
                    item.classList.remove('active');
                });

                this.classList.add('active');
                moveIndicator(this);

            });

        });

        const initialActive =
            navigationWrapper.querySelector('a.active') ||
            navigationLinks[0];

        moveIndicator(initialActive);

        window.addEventListener('resize', function () {

            const activeLink =
                navigationWrapper.querySelector('a.active');

            moveIndicator(activeLink);

        });

    }


    // =========================================
    // 2. PENCARIAN, FILTER, DAN KATALOG GAME
    // =========================================

    const searchInput = document.querySelector('.search-box input');
    const searchForm = document.querySelector('.search-box');

    const gameCards = document.querySelectorAll('.game-card');
    const categoryButtons = document.querySelectorAll('.category-tabs button');
    const gameGrid = document.querySelector('.game-grid');

    const showAllButton = document.getElementById('showAllGames');
    const loadMoreButton = document.getElementById('loadMoreGames');

    let activeCategory = 'all';
    let visibleGameLimit = 8;

    const GAMES_PER_LOAD = 8;

    if (gameGrid) {

        const emptyMessage = document.createElement('p');

        emptyMessage.className = 'search-empty';
        emptyMessage.textContent = 'Game yang kamu cari tidak ditemukan.';
        emptyMessage.style.display = 'none';
        emptyMessage.style.color = '#999999';
        emptyMessage.style.padding = '20px 0';

        gameGrid.after(emptyMessage);

        function getFilteredGames() {

            const keyword = searchInput
                ? searchInput.value.toLowerCase().trim()
                : '';

            return Array.from(gameCards).filter(function (card) {

                const gameName = card.textContent.toLowerCase();
                const gameCategory = card.dataset.category;

                const matchesSearch = gameName.includes(keyword);

                const matchesCategory =
                    activeCategory === 'all' ||
                    gameCategory === activeCategory;

                return matchesSearch && matchesCategory;

            });

        }

        function renderGames() {

            const filteredGames = getFilteredGames();
            const totalGames = filteredGames.length;

            let displayedGames = 0;

            gameCards.forEach(function (card) {
                card.style.display = 'none';
            });

            filteredGames.forEach(function (card, index) {

                if (index < visibleGameLimit) {

                    card.style.display = '';
                    displayedGames++;

                }

            });

            emptyMessage.style.display =
                totalGames === 0 ? 'block' : 'none';

            if (loadMoreButton) {

                loadMoreButton.style.display =
                    displayedGames < totalGames ? 'inline-flex' : 'none';

            }

            if (showAllButton) {

                showAllButton.style.display =
                    displayedGames < totalGames ? 'inline-flex' : 'none';

            }

        }

        if (loadMoreButton) {

            loadMoreButton.addEventListener('click', function () {

                visibleGameLimit += GAMES_PER_LOAD;
                renderGames();

            });

        }

        if (showAllButton) {

            showAllButton.addEventListener('click', function () {

                visibleGameLimit = gameCards.length;
                renderGames();

                document.querySelector('#topup')?.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

            });

        }

        if (searchInput) {

            searchInput.addEventListener('input', function () {

                visibleGameLimit = GAMES_PER_LOAD;
                renderGames();

            });

        }

        if (searchForm) {

            searchForm.addEventListener('submit', function (event) {

                event.preventDefault();

                visibleGameLimit = GAMES_PER_LOAD;
                renderGames();

                document.querySelector('#topup')?.scrollIntoView({
                    behavior: 'smooth'
                });

            });

        }

        categoryButtons.forEach(function (button) {

            button.addEventListener('click', function () {

                activeCategory = button.dataset.filter;
                visibleGameLimit = GAMES_PER_LOAD;

                categoryButtons.forEach(function (item) {
                    item.classList.remove('category-active');
                });

                button.classList.add('category-active');

                renderGames();

            });

        });

        renderGames();

    }


    // =========================================
    // 3. FORM AKUN GAME DINAMIS
    // =========================================

    const accountSection =
        document.getElementById('gameAccountSection');

    const accountMessage =
        document.getElementById('accountMessage');

    const customerContact =
        document.getElementById('customerContact') ||
        document.querySelector('[name="customer_contact"]');

    // Mengambil seluruh input akun dari Blade.
    // Setiap game dapat memiliki field yang berbeda.

    const accountFields = Array.from(
        document.querySelectorAll('[data-account-field]')
    ).filter(function (field) {

        return field.name !== 'customer_contact';

    });

    function getAccountFieldName(field) {

        return field.dataset.accountField ||
            field.name ||
            'Data Akun';

    }

    function getAccountFieldLabel(field) {

        const associatedLabel = field.id
            ? document.querySelector(`label[for="${field.id}"]`)
            : null;

        return field.dataset.label ||
            (associatedLabel ? associatedLabel.textContent.trim() : '') ||
            getAccountFieldName(field);

    }

    function getMissingAccountField() {

        for (const field of accountFields) {

            if (!field.value || !field.value.trim()) {
                return field;
            }

        }

        if (!customerContact || !customerContact.value.trim()) {
            return customerContact;
        }

        return null;

    }

    function showAccountWarning() {

        const missingField = getMissingAccountField();

        if (!missingField) {
            return true;
        }

        const fieldLabel = missingField === customerContact
            ? 'Nomor WhatsApp'
            : getAccountFieldLabel(missingField);

        Swal.fire({

            icon: 'warning',
            title: 'Data Belum Lengkap',

            text: `Silakan lengkapi ${fieldLabel} terlebih dahulu.`,

            background: '#171717',
            color: '#f5f5f5',

            confirmButtonText: 'Isi Data',
            confirmButtonColor: '#c0c0c0',

            customClass: {
                popup: 'envy-swal-popup',
                confirmButton: 'envy-swal-confirm'
            }

        }).then(function () {

            accountSection?.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });

            setTimeout(function () {
                missingField?.focus();
            }, 400);

        });

        return false;

    }


    // =========================================
    // 4. ELEMEN PILIHAN PRODUK
    // =========================================

    const nominalCards = document.querySelectorAll('.nominal-card');

    const selectedProductName =
        document.getElementById('selectedProductName');

    const selectedProductPrice =
        document.getElementById('selectedProductPrice');

    const selectionMessage =
        document.getElementById('selectionMessage');

    const accountContinueButton =
        document.getElementById('accountContinueButton');


    // =========================================
    // 5. ELEMEN JUMLAH PRODUK
    // =========================================

    const decreaseQuantity =
        document.getElementById('decreaseQuantity');

    const increaseQuantity =
        document.getElementById('increaseQuantity');

    const selectedQuantity =
        document.getElementById('selectedQuantity');

    let selectedNominal = null;
    let quantity = 1;

    const MIN_QUANTITY = 1;
    const MAX_QUANTITY = 99;


    // =========================================
    // 6. UPDATE RINGKASAN PESANAN
    // =========================================

    function updateOrderSummary() {

        if (!selectedNominal) {
            return;
        }

        const totalPrice =
            selectedNominal.price * quantity;

        if (selectedProductName) {

            selectedProductName.textContent =
                selectedNominal.name;

        }

        if (selectedQuantity) {

            selectedQuantity.textContent =
                quantity;

        }

        if (selectedProductPrice) {

            selectedProductPrice.textContent =
                'Rp ' + totalPrice.toLocaleString('id-ID');

        }

        if (decreaseQuantity) {

            decreaseQuantity.disabled =
                quantity <= MIN_QUANTITY;

        }

        if (increaseQuantity) {

            increaseQuantity.disabled =
                quantity >= MAX_QUANTITY;

        }

    }


    // =========================================
    // 7. PILIH MEMBERSHIP / DIAMOND / NOMINAL
    // =========================================

    nominalCards.forEach(function (card) {

        card.addEventListener('click', function () {

            const name = card.dataset.name;
            const price = Number(card.dataset.price);

            if (!name || !Number.isFinite(price) || price <= 0) {

                Swal.fire({

                    icon: 'error',
                    title: 'Produk Tidak Valid',

                    text: 'Informasi produk atau harga tidak dapat dibaca.',

                    background: '#171717',
                    color: '#f5f5f5',

                    confirmButtonText: 'Oke',
                    confirmButtonColor: '#c0c0c0'

                });

                return;

            }

            nominalCards.forEach(function (item) {

                item.classList.remove('active');
                item.setAttribute('aria-pressed', 'false');

            });

            card.classList.add('active');
            card.setAttribute('aria-pressed', 'true');

            selectedNominal = {
                name: name,
                price: price
            };

            quantity = 1;

            updateOrderSummary();

            if (selectionMessage) {

                selectionMessage.textContent =
                    'Produk berhasil dipilih. Atur jumlah pembelian sesuai kebutuhan.';

            }

            if (accountMessage) {
                accountMessage.textContent = '';
            }

        });

    });


    // =========================================
    // 8. TOMBOL KURANG (-)
    // =========================================

    if (decreaseQuantity) {

        decreaseQuantity.addEventListener('click', function () {

            if (!selectedNominal) {
                return;
            }

            if (quantity > MIN_QUANTITY) {

                quantity--;
                updateOrderSummary();

            }

        });

    }


    // =========================================
    // 9. TOMBOL TAMBAH (+)
    // =========================================

    if (increaseQuantity) {

        increaseQuantity.addEventListener('click', function () {

            if (!selectedNominal) {
                return;
            }

            if (quantity < MAX_QUANTITY) {

                quantity++;
                updateOrderSummary();

            }

        });

    }


    // =========================================
    // 10. VALIDASI NOMOR WHATSAPP
    // =========================================

    function validateCustomerContact() {

        if (!customerContact) {
            return false;
        }

        const phone = customerContact.value.trim();

        const phonePattern = /^[0-9]{10,15}$/;

        if (!phonePattern.test(phone)) {

            Swal.fire({

                icon: 'error',
                title: 'Nomor WhatsApp Tidak Valid',

                text: 'Masukkan nomor WhatsApp dengan 10 sampai 15 digit angka.',

                background: '#171717',
                color: '#f5f5f5',

                confirmButtonText: 'Perbaiki Nomor',
                confirmButtonColor: '#c0c0c0'

            }).then(function () {
                customerContact.focus();
            });

            return false;

        }

        return true;

    }


    // =========================================
    // 11. TOMBOL LANJUTKAN PESANAN
    // =========================================

    if (accountContinueButton) {

        accountContinueButton.addEventListener('click', function () {

            // Periksa apakah produk sudah dipilih.

            if (!selectedNominal) {

                Swal.fire({

                    icon: 'info',
                    title: 'Produk Belum Dipilih',

                    text: 'Silakan pilih nominal atau membership terlebih dahulu.',

                    background: '#171717',
                    color: '#f5f5f5',

                    confirmButtonText: 'Pilih Produk',
                    confirmButtonColor: '#c0c0c0'

                });

                document.querySelector('.nominal-section')
                    ?.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });

                return;

            }


            // Periksa seluruh field akun game.

            if (!showAccountWarning()) {
                return;
            }


            // Validasi WhatsApp.

            if (!validateCustomerContact()) {
                return;
            }


            // Ambil form checkout.

            const checkoutForm =
                document.getElementById('checkoutForm');

            const checkoutProductName =
                document.getElementById('checkoutProductName');

            const checkoutQuantity =
                document.getElementById('checkoutQuantity');

            const checkoutContact =
                document.getElementById('checkoutContact');

            if (
                !checkoutForm ||
                !checkoutProductName ||
                !checkoutQuantity ||
                !checkoutContact
            ) {

                Swal.fire({

                    icon: 'error',
                    title: 'Form Checkout Tidak Ditemukan',

                    text: 'Silakan periksa kembali form checkout pada halaman game.',

                    background: '#171717',
                    color: '#f5f5f5',

                    confirmButtonText: 'Oke'

                });

                return;

            }


            // Siapkan data pesanan.

            const phone = customerContact.value.trim();

            const totalPrice =
                selectedNominal.price * quantity;

            checkoutProductName.value =
                selectedNominal.name;

            checkoutQuantity.value =
                quantity;

            checkoutContact.value =
                phone;


            // Ambil seluruh data akun secara dinamis.

            const accountDetails = accountFields.map(function (field) {

                return {

                    label: getAccountFieldLabel(field),
                    value: field.value.trim()

                };

            });


            // Buat daftar data akun untuk konfirmasi.

            const accountConfirmation = accountDetails.map(function (item) {

                return `
                    <p>
                        <b style="color:#f5f5f5;">
                            ${escapeHTML(item.label)}:
                        </b>
                        ${escapeHTML(item.value)}
                    </p>
                `;

            }).join('');


            // Tampilkan konfirmasi pesanan.

            Swal.fire({

                icon: 'question',
                title: 'Konfirmasi Pesanan',

                html: `

                    <div style="
                        text-align:left;
                        color:#bbbbbb;
                        font-size:14px;
                        line-height:1.9;
                    ">

                        <p>
                            <b style="color:#f5f5f5;">Produk:</b>
                            ${escapeHTML(selectedNominal.name)}
                        </p>

                        <p>
                            <b style="color:#f5f5f5;">Jumlah:</b>
                            ${quantity}
                        </p>

                        <p>
                            <b style="color:#f5f5f5;">Harga Satuan:</b>
                            Rp ${selectedNominal.price.toLocaleString('id-ID')}
                        </p>

                        <p>
                            <b style="color:#f5f5f5;">Total Harga:</b>
                            Rp ${totalPrice.toLocaleString('id-ID')}
                        </p>

                        <hr style="border-color:#383838;">

                        <p style="
                            color:#f5f5f5;
                            font-weight:600;
                        ">
                            Data Akun Game
                        </p>

                        ${accountConfirmation}

                        <p>
                            <b style="color:#f5f5f5;">WhatsApp:</b>
                            ${escapeHTML(phone)}
                        </p>

                    </div>

                `,

                background: '#171717',
                color: '#f5f5f5',

                showCancelButton: true,

                confirmButtonText: 'Lanjutkan',
                cancelButtonText: 'Periksa Kembali',

                confirmButtonColor: '#c0c0c0',
                cancelButtonColor: '#444444',

                customClass: {
                    popup: 'envy-swal-popup',
                    confirmButton: 'envy-swal-confirm'
                }

            }).then(function (result) {

                if (result.isConfirmed) {

                    checkoutForm.submit();

                }

            });

        });

    }


    // =========================================
    // 12. FUNGSI ESCAPE HTML
    // =========================================

    function escapeHTML(value) {

        return String(value).replace(/[&<>"']/g, function (character) {

            const entities = {

                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'

            };

            return entities[character];

        });

    }

});


// =========================================
// 13. COUNTRY SELECTOR
// ENVYTHANPEDIA
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const languageButton = document.getElementById('languageButton');
    const languageDropdown = document.getElementById('languageDropdown');
    const selectedFlag = document.getElementById('selectedFlag');

    const languageOptions = document.querySelectorAll('.language-option');

    const countryForm = document.getElementById('countryForm');
    const countryCodeInput = document.getElementById('countryCodeInput');

    if (!languageButton || !languageDropdown || !selectedFlag) {
        return;
    }

    // Buka dan tutup dropdown
    languageButton.addEventListener('click', function (event) {

        event.stopPropagation();
        languageDropdown.classList.toggle('show');

    });

    // Pilih negara
    languageOptions.forEach(function (option) {

        option.addEventListener('click', function (event) {

            event.stopPropagation();

            const country = this.dataset.country;

            if (!countryForm || !countryCodeInput) {
                console.error('Form pilihan negara tidak ditemukan.');
                return;
            }

            // Simpan kode negara ke input
            countryCodeInput.value = country;

            // Perbarui bendera
            selectedFlag.className = 'fi fi-' + country;

            // Perbarui status aktif
            languageOptions.forEach(function (item) {
                item.classList.remove('active');
            });

            this.classList.add('active');

            // Tutup dropdown
            languageDropdown.classList.remove('show');

            // Kirim pilihan ke Laravel
            countryForm.submit();

        });

    });

    // Tutup dropdown ketika klik di luar
    document.addEventListener('click', function (event) {

        if (!event.target.closest('.language-selector')) {
            languageDropdown.classList.remove('show');
        }

    });

});

// =========================================
// 14. HEADER TRANSPARENT ON SCROLL
// ENVYTHANPEDIA
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const header = document.querySelector('.site-header');

    if (!header) return;

    function handleHeaderScroll() {

        if (window.scrollY > 50) {

            header.classList.add('scrolled');

        } else {

            header.classList.remove('scrolled');

        }

    }

    window.addEventListener('scroll', handleHeaderScroll);

    handleHeaderScroll();

});


// =========================================
// 15. HERO BANNER AUTOMATIC CAROUSEL
// ENVYTHANPEDIA
// =========================================

document.addEventListener('DOMContentLoaded', function () {

    const heroBanner = document.querySelector('.hero-banner');

    if (!heroBanner) return;

    const slides =
        heroBanner.querySelectorAll('.hero-slide');

    const dots =
        heroBanner.querySelectorAll('.pagination-dot');

    const prevButton =
        heroBanner.querySelector('.hero-prev');

    const nextButton =
        heroBanner.querySelector('.hero-next');

    if (slides.length === 0) return;

    let currentSlide = 0;
    let slideInterval = null;

    const SLIDE_DURATION = 5000;


    // TAMPILKAN SLIDE

    function showSlide(index) {

        currentSlide = (index + slides.length) % slides.length;

        slides.forEach(function (slide, slideIndex) {

            slide.classList.toggle(
                'active',
                slideIndex === currentSlide
            );

        });

        dots.forEach(function (dot, dotIndex) {

            dot.classList.toggle(
                'active',
                dotIndex === currentSlide
            );

        });

    }


    // SLIDE BERIKUTNYA

    function nextSlide() {
        showSlide(currentSlide + 1);
    }


    // SLIDE SEBELUMNYA

    function previousSlide() {
        showSlide(currentSlide - 1);
    }


    // HENTIKAN AUTOPLAY

    function stopSlideshow() {

        if (slideInterval !== null) {

            clearInterval(slideInterval);
            slideInterval = null;

        }

    }


    // MULAI AUTOPLAY

    function startSlideshow() {

        stopSlideshow();

        slideInterval = setInterval(function () {

            nextSlide();

        }, SLIDE_DURATION);

    }


    // RESET AUTOPLAY

    function resetSlideshow() {
        startSlideshow();
    }


    // TOMBOL NEXT

    if (nextButton) {

        nextButton.addEventListener('click', function () {

            nextSlide();
            resetSlideshow();

        });

    }


    // TOMBOL PREVIOUS

    if (prevButton) {

        prevButton.addEventListener('click', function () {

            previousSlide();
            resetSlideshow();

        });

    }


    // KLIK INDIKATOR

    dots.forEach(function (dot, index) {

        dot.addEventListener('click', function () {

            showSlide(index);
            resetSlideshow();

        });

    });


    // JEDA SAAT KURSOR BERADA DI ATAS BANNER

    heroBanner.addEventListener('mouseenter', stopSlideshow);

    heroBanner.addEventListener('mouseleave', startSlideshow);


    // TAMPILKAN BANNER PERTAMA

    showSlide(0);


    // MULAI SLIDESHOW

    startSlideshow();

});
