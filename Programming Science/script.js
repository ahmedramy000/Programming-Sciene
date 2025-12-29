// Programming Science JavaScript
const TRANSLATIONS = {
    en: {
        login: 'Login',
        signup: 'Sign Up',
        search: 'Search apps, categories, developers...',
        cart: 'Cart',
        welcome: 'Welcome',
        logout: 'Logout',
        profile: 'Profile',
        aiAssistant: 'AI Assistant',
        askAnything: 'Ask me anything...',
        send: 'Send',
        yourProfile: 'Your Profile',
        username: 'Username',
        email: 'Email',
        changePassword: 'Change Password',
        currentPassword: 'Current Password',
        newPassword: 'New Password',
        confirmPassword: 'Confirm Password',
        forgotPassword: 'Forgot Password',
        resetPassword: 'Reset Password',
        uploadPhoto: 'Upload Photo',
        linkedAccounts: 'Linked Accounts',
        linkGoogle: 'Link Google',
        linkFacebook: 'Link Facebook',
        none: 'None',
        errorLoading: 'Error loading',
        photoUploaded: 'Photo uploaded successfully',
        uploadError: 'Upload failed',
        passwordChanged: 'Password changed successfully',
        passwordChangeError: 'Failed to change password',
        passwordMismatch: 'Passwords do not match',
        resetEmailSent: 'Reset email sent',
        resetError: 'Failed to send reset email',
        deleteAccount: 'Delete Account',
        deleteAccountWarning: 'Warning: This action cannot be undone. All your data will be permanently deleted.',
        enterPasswordToDelete: 'Enter your password to confirm',
        confirmDeleteAccount: 'Are you sure you want to delete your account? This action cannot be undone.',
        accountDeleted: 'Account deleted successfully',
        deleteAccountError: 'Failed to delete account',
        passwordRequired: 'Password is required',
        // Add more as needed
    },
    ar: {
        login: 'تسجيل الدخول',
        signup: 'إنشاء حساب',
        search: 'البحث عن التطبيقات، الفئات، المطورين...',
        cart: 'السلة',
        welcome: 'مرحبا',
        logout: 'تسجيل الخروج',
        profile: 'الملف الشخصي',
        aiAssistant: 'المساعد الذكي',
        askAnything: 'اسألني أي شيء...',
        send: 'إرسال',
        yourProfile: 'ملفك الشخصي',
        username: 'اسم المستخدم',
        email: 'البريد الإلكتروني',
        changePassword: 'تغيير كلمة المرور',
        currentPassword: 'كلمة المرور الحالية',
        newPassword: 'كلمة المرور الجديدة',
        confirmPassword: 'تأكيد كلمة المرور',
        forgotPassword: 'نسيت كلمة المرور',
        resetPassword: 'إعادة تعيين كلمة المرور',
        uploadPhoto: 'رفع الصورة',
        linkedAccounts: 'الحسابات المربوطة',
        linkGoogle: 'ربط جوجل',
        linkFacebook: 'ربط فيسبوك',
        none: 'لا يوجد',
        errorLoading: 'خطأ في التحميل',
        photoUploaded: 'تم رفع الصورة بنجاح',
        uploadError: 'فشل في الرفع',
        passwordChanged: 'تم تغيير كلمة المرور بنجاح',
        passwordChangeError: 'فشل في تغيير كلمة المرور',
        passwordMismatch: 'كلمات المرور غير متطابقة',
        resetEmailSent: 'تم إرسال بريد إعادة التعيين',
        resetError: 'فشل في إرسال بريد إعادة التعيين',
        deleteAccount: 'حذف الحساب',
        deleteAccountWarning: 'تحذير: لا يمكن التراجع عن هذا الإجراء. سيتم حذف جميع بياناتك نهائياً.',
        enterPasswordToDelete: 'أدخل كلمة المرور للتأكيد',
        confirmDeleteAccount: 'هل أنت متأكد من حذف حسابك؟ لا يمكن التراجع عن هذا الإجراء.',
        accountDeleted: 'تم حذف الحساب بنجاح',
        deleteAccountError: 'فشل في حذف الحساب',
        passwordRequired: 'كلمة المرور مطلوبة',
    },
    fr: {
        login: 'Connexion',
        signup: 'S\'inscrire',
        search: 'Rechercher des apps, catégories, développeurs...',
        cart: 'Panier',
        welcome: 'Bienvenue',
        logout: 'Déconnexion',
        profile: 'Profil',
        aiAssistant: 'Assistant IA',
        askAnything: 'Demandez-moi n\'importe quoi...',
        send: 'Envoyer',
        yourProfile: 'Votre Profil',
        username: 'Nom d\'utilisateur',
        email: 'Email',
        changePassword: 'Changer le mot de passe',
        currentPassword: 'Mot de passe actuel',
        newPassword: 'Nouveau mot de passe',
        confirmPassword: 'Confirmer le mot de passe',
        forgotPassword: 'Mot de passe oublié',
        resetPassword: 'Réinitialiser le mot de passe',
        uploadPhoto: 'Télécharger la photo',
        linkedAccounts: 'Comptes liés',
        linkGoogle: 'Lier Google',
        linkFacebook: 'Lier Facebook',
        none: 'Aucun',
        errorLoading: 'Erreur de chargement',
        photoUploaded: 'Photo téléchargée avec succès',
        uploadError: 'Échec du téléchargement',
        passwordChanged: 'Mot de passe changé avec succès',
        passwordChangeError: 'Échec du changement de mot de passe',
        passwordMismatch: 'Les mots de passe ne correspondent pas',
        resetEmailSent: 'Email de réinitialisation envoyé',
        resetError: 'Échec de l\'envoi de l\'email de réinitialisation',
        deleteAccount: 'Supprimer le compte',
        deleteAccountWarning: 'Avertissement: Cette action ne peut pas être annulée. Toutes vos données seront supprimées définitivement.',
        enterPasswordToDelete: 'Entrez votre mot de passe pour confirmer',
        confirmDeleteAccount: 'Êtes-vous sûr de vouloir supprimer votre compte? Cette action ne peut pas être annulée.',
        accountDeleted: 'Compte supprimé avec succès',
        deleteAccountError: 'Échec de la suppression du compte',
        passwordRequired: 'Le mot de passe est requis',
    }
};

let currentLang = 'en';

function t(key) {
    return TRANSLATIONS[currentLang][key] || key;
}

function setLanguage(lang) {
    currentLang = lang;
    // Update UI texts
    $('#search').placeholder = t('search');
    $('#chatInput').placeholder = t('askAnything');
    $('#sendChat').textContent = t('send');
    // Update other elements as needed
    renderAuthUI();
}
const PRODUCTS = [
    {id:1,name:'Focus Timer',dev:'Breeze Labs',price:0.00,rating:4.8,category:'Productivity',desc:'Simple pomodoro timer with stats and themes',icon:'⏱️',collection:'apps'},
    {id:2,name:'SketchPad',dev:'Ink Studio',price:4.99,rating:4.6,category:'Creativity',desc:'A minimal drawing app with layers and export',icon:'🎨',collection:'apps'},
    {id:3,name:'Pocket Recipes',dev:'YumApps',price:1.99,rating:4.7,category:'Food',desc:'Save, categorize and share recipes',icon:'🍲',collection:'apps'},
    {id:4,name:'RunTrack',dev:'Stride',price:2.99,rating:4.5,category:'Health',desc:'Track runs, pace and routes with maps',icon:'🏃‍♂️',collection:'apps'},
    {id:5,name:'Chatly',dev:'Comms Inc',price:0.00,rating:4.3,category:'Social',desc:'Lightweight messaging with stickers',icon:'💬',collection:'apps'},
    {id:6,name:'ExpenseEye',dev:'Ledger Co',price:3.49,rating:4.9,category:'Finance',desc:'Track spending, budgets and insights',icon:'💳',collection:'apps'},
    {id:7,name:'Space Blaster',dev:'Galaxy Games',price:1.99,rating:4.4,category:'Arcade',desc:'Fast-paced space shooter',icon:'🚀',collection:'games'},
    {id:8,name:'Puzzle Quest',dev:'BrainFun',price:0.99,rating:4.5,category:'Puzzle',desc:'Challenging puzzle adventures',icon:'🧩',collection:'games'}
];

const WORKS = [
    {id:'w1',title:'Portfolio Website',desc:'Built a responsive portfolio using HTML/CSS/JS',link:'#'},
    {id:'w2',title:'Task Manager App',desc:'A simple task manager with localStorage sync and offline support',link:'#'}
];

const JOBS = [
    {id:'j1',title:'Frontend Developer — ACME Corp',desc:'Worked on UI components, performance and accessibility (2022-2024)'},
    {id:'j2',title:'Software Engineer — TechSoft',desc:'Backend and integration work, REST APIs and data pipelines (2019-2022)'},
    {id:'j3',title:'Junior Developer — StartupXYZ',desc:'Built mobile apps and web services from scratch (2017-2019)'}
];

let cart = loadCart();
let activeCategory = 'all';
let activeCollection = 'all';
let currentUser = null; // {username, email}

function $(sel){return document.querySelector(sel)}
function $all(sel){return Array.from(document.querySelectorAll(sel))}

function init(){
    // Detect language
    const userLang = navigator.language.split('-')[0];
    if (['en', 'ar', 'fr'].includes(userLang)) {
        currentLang = userLang;
    }
    $('#langSelect').value = currentLang;
    setLanguage(currentLang);

    // Ensure auth modal is closed on page load
    closeAuthModal();

    if(location.protocol !== 'https:') alert('For security, please access this site over HTTPS.');
    
    // Check auth and then decide what to show
    checkAuth().then(() => {
        if(!currentUser){
            openSignupModal();
            document.body.classList.add('auth-required');
        } else {
            renderCollections();
            renderCategories();
            renderProducts();
            renderWorks();
            renderJobs();
            renderCart();
            renderAuthUI();
            setupListeners();
        }
    });
}

function renderCategories(){
    const cats = ['all', ...new Set(PRODUCTS.map(p=>p.category))];
    const ul = $('#categoryList');
    ul.innerHTML = '';
    cats.forEach(cat=>{
        const li = document.createElement('li');
        li.textContent = cat;
        li.dataset.cat = cat;
        if(cat==='all') li.classList.add('active');
        li.addEventListener('click',()=>{
            $all('#categoryList li').forEach(n=>n.classList.remove('active'));
            li.classList.add('active');
            activeCategory = cat;
            // when choosing a category, show product grid and hide portfolio
            $('#works').style.display = 'none';
            $('#jobs').style.display = 'none';
            renderProducts();
        });
        ul.appendChild(li);
    });
}

function renderCollections(){
    const ul = $('#collectionList');
    if(!ul) return;
    ul.innerHTML = '';
    const cols = [
        {id:'all',label:'All'},
        {id:'apps',label:'Apps'},
        {id:'games',label:'Games'},
        {id:'works',label:'My Works'},
        {id:'jobs',label:'My Jobs'}
    ];
    cols.forEach(c=>{
        const li = document.createElement('li');
        li.textContent = c.label;
        li.dataset.col = c.id;
        if(c.id==='all') li.classList.add('active');
        li.addEventListener('click',()=>{
            $all('#collectionList li').forEach(n=>n.classList.remove('active'));
            li.classList.add('active');
            activeCollection = c.id;
            // show/hide sections
            if(c.id==='works'){
                $('#works').style.display = 'block';
                $('#jobs').style.display = 'none';
                $('#products').style.display = 'none';
            } else if(c.id==='jobs'){
                $('#works').style.display = 'none';
                $('#jobs').style.display = 'block';
                $('#products').style.display = 'none';
            } else {
                $('#works').style.display = 'none';
                $('#jobs').style.display = 'none';
                $('#products').style.display = 'grid';
            }
            renderProducts();
        });
        ul.appendChild(li);
    });
}

function renderWorks(){
    const el = $('#works');
    if(!el) return;
    el.innerHTML = '<h3>My Works</h3>';
    const grid = document.createElement('div'); grid.className='product-grid';
    WORKS.forEach(w=>{
        const c = document.createElement('div'); c.className='card';
        c.innerHTML = `<div class='title'>${w.title}</div><div class='sub'>${w.desc}</div><div style="margin-top:8px"><a href='${w.link}'>View</a></div>`;
        grid.appendChild(c);
    });
    el.appendChild(grid);
    el.style.display = 'none';
}

function renderJobs(){
    const el = $('#jobs');
    if(!el) return;
    el.innerHTML = '<h3>My Jobs</h3>';
    const grid = document.createElement('div'); grid.className='product-grid';
    JOBS.forEach(j=>{
        const c = document.createElement('div'); c.className='card';
        c.innerHTML = `<div class='title'>${j.title}</div><div class='sub'>${j.desc}</div>`;
        grid.appendChild(c);
    });
    el.appendChild(grid);
    el.style.display = 'none';
}

function renderProducts(){
    const container = $('#products');
    if(!container) return;
    // If portfolio collections are selected we don't show product grid
    if(activeCollection==='works' || activeCollection==='jobs'){
        container.innerHTML = '';
        return;
    }
    const q = $('#search').value.trim().toLowerCase();
    const sort = $('#sortSelect').value;
    let list = PRODUCTS.slice();
    // collection filter (apps/games)
    if(activeCollection==='apps' || activeCollection==='games'){
        list = list.filter(p=>p.collection===activeCollection);
    }
    if(activeCategory!=='all') list = list.filter(p=>p.category===activeCategory);
    if(q) list = list.filter(p=> (p.name+ ' ' + p.dev + ' ' + p.category + ' ' + p.desc).toLowerCase().includes(q));
    if(sort==='rating') list.sort((a,b)=>b.rating-a.rating);
    if(sort==='price-asc') list.sort((a,b)=>a.price-b.price);
    if(sort==='price-desc') list.sort((a,b)=>b.price-a.price);
    container.innerHTML = '';
    list.forEach(p=>{
        const card = document.createElement('article');
        card.className = 'card';
        card.innerHTML = `
            <div style='display:flex;gap:12px;align-items:center'>
                <div class='app-icon'>${p.icon}</div>
                <div style='flex:1'>
                    <div class='title'>${p.name}</div>
                    <div class='sub'>${p.dev} · ${p.category}</div>
                </div>
            </div>
            <div class='meta'>
                <div class='price'>${p.price===0? 'Free' : '$'+p.price.toFixed(2)}</div>
                <div style='display:flex;gap:8px;align-items:center'>
                    <div class='rating'>⭐ ${p.rating}</div>
                    <button data-id='${p.id}' class='buy'>View</button>
                </div>
            </div>`;
        container.appendChild(card);
    });

    $all('.buy').forEach(btn=>btn.addEventListener('click',e=>{
        const id = Number(e.currentTarget.dataset.id);
        openProductModal(id);
    }));
}

function openProductModal(id){
    const p = PRODUCTS.find(x=>x.id===id);
    const modal = $('#productModal');
    const body = $('#modalBody');
    body.innerHTML = `
        <div style='display:flex;gap:18px;align-items:flex-start'>
            <div style='flex:0 0 100px'><div class='app-icon' style='width:100px;height:100px;font-size:42px'>${p.icon}</div></div>
            <div style='flex:1'>
                <h2>${p.name}</h2>
                <div class='sub'>${p.dev} · ${p.category} · ⭐ ${p.rating}</div>
                <p style='margin-top:12px;color:var(--muted)'>${p.desc}</p>
                <div style='margin-top:18px;display:flex;gap:10px;align-items:center'>
                                <div class='price' style='font-size:18px'>${p.price===0? 'Free' : '$'+p.price.toFixed(2)}</div>
                                <button id='addCart' class='primary'>Add to Cart</button>
                                <button id='downloadBtn' class='primary' style='background:var(--accent);margin-left:6px'>Download</button>
                </div>
            </div>
        </div>`;

                $('#addCart').addEventListener('click',()=>{ addToCart(p.id); closeModal(); openCart(); });
                $('#downloadBtn').addEventListener('click',()=>{
                    if(p.price>0){
                        const ok = confirm(`Purchase ${p.name} for $${p.price.toFixed(2)}?`);
                        if(!ok) return;
                        // In a real app you would charge the user here.
                    }
                    downloadProduct(p.id);
                    closeModal();
                });
    modal.setAttribute('aria-hidden','false');
    $('#closeModal').focus();
}

function downloadProduct(id){
    if(!currentUser){ alert('Please log in to download.'); return; }
    const p = PRODUCTS.find(x=>x.id===id); if(!p) return;
    const text = `Placeholder installer for ${p.name}\nDeveloper: ${p.dev}\nDescription: ${p.desc}\nGenerated: ${new Date().toISOString()}`;
    const blob = new Blob([text], {type:'application/octet-stream'});
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    const safe = p.name.replace(/[^a-z0-9]+/gi,'_');
    a.download = `${safe}.zip`;
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
    saveDownloadHistory(id);
}            function saveDownloadHistory(id){
                try{
                    const key = 'mini-store-downloads';
                    const cur = JSON.parse(localStorage.getItem(key) || '[]');
                    cur.unshift({id,when:Date.now()});
                    // keep last 50
                    localStorage.setItem(key, JSON.stringify(cur.slice(0,50)));
                }catch(e){/* ignore */}
            }

function closeModal(){
    const modal = $('#productModal');
    modal.setAttribute('aria-hidden','true');
}

function closeAuthModal(){
    const modal = $('#authModal');
    modal.setAttribute('aria-hidden','true');
}

function closeChatModal(){
    $('#chatModal').setAttribute('aria-hidden','true');
}

function openChatModal(){
    const modal = $('#chatModal');
    const body = $('#chatBody');
    body.innerHTML = `
        <h2>${t('aiAssistant')}</h2>
        <div id="chatMessages"></div>
        <input id="chatInput" placeholder="${t('askAnything')}">
        <button id="sendChat">${t('send')}</button>
    `;
    modal.setAttribute('aria-hidden','false');
    $('#sendChat').addEventListener('click', sendChatMessage);
    $('#chatInput').addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendChatMessage();
    });
}

function sendChatMessage(){
    const input = $('#chatInput');
    const msg = input.value.trim();
    if (!msg) return;
    addChatMessage('user', msg);
    input.value = '';
    // Simple AI responses
    setTimeout(() => {
        const response = getAIResponse(msg);
        addChatMessage('ai', response);
    }, 500);
}

function addChatMessage(sender, text){
    const messages = $('#chatMessages');
    const msgDiv = document.createElement('div');
    msgDiv.className = `chat-msg ${sender}`;
    msgDiv.textContent = text;
    messages.appendChild(msgDiv);
    messages.scrollTop = messages.scrollHeight;
}

function getAIResponse(msg){
    const lower = msg.toLowerCase();
    if (lower.includes('hello') || lower.includes('hi')) return 'Hello! How can I help you today?';
    if (lower.includes('help')) return 'I can assist with navigating the site, answering questions about apps, or general support.';
    if (lower.includes('download')) return 'To download an app, view its details and click Download. You need to be logged in.';
    if (lower.includes('cart')) return 'Add items to your cart and checkout when ready.';
    return 'I\'m here to help! Ask me about the site or apps.';
}

function setupListeners(){
    $('#closeModal').addEventListener('click',closeModal);
    $('#search').addEventListener('input',debounce(renderProducts,200));
    $('#sortSelect').addEventListener('change',renderProducts);
    $('#cartBtn').addEventListener('click',openCart);
    $('#closeCart').addEventListener('click',closeCart);
    $('#checkoutBtn').addEventListener('click',checkout);
}

function openCart(){
    const cs = $('#cartSidebar');
    cs.classList.add('open');
    cs.classList.remove('closed');
}
function closeCart(){
    const cs = $('#cartSidebar');
    cs.classList.remove('open');
}

function addToCart(id,qty=1){
    const item = cart.find(i=>i.id===id);
    if(item) item.qty += qty; else cart.push({id,qty});
    saveCart();
    renderCart();
}

function changeQty(id,delta){
    const item = cart.find(i=>i.id===id); if(!item) return; item.qty += delta; if(item.qty<=0) cart = cart.filter(i=>i.id!==id); saveCart(); renderCart();
}

function removeItem(id){ cart = cart.filter(i=>i.id!==id); saveCart(); renderCart(); }

function renderCart(){
    const itemsEl = $('#cartItems'); itemsEl.innerHTML = '';
    let total = 0;
    cart.forEach(ci=>{
        const p = PRODUCTS.find(x=>x.id===ci.id);
        const row = document.createElement('div'); row.className='cart-item';
        row.innerHTML = `
            <div style='flex:0 0 48px'><div class='app-icon' style='width:48px;height:48px;font-size:22px'>${p.icon}</div></div>
            <div style='flex:1'>
                <div class='name'>${p.name}</div>
                <div class='sub'>${p.dev}</div>
                <div style='margin-top:8px;display:flex;gap:8px;align-items:center'>
                    <button class='qty' data-id='${p.id}' data-d='-1'>-</button>
                    <div>${ci.qty}</div>
                    <button class='qty' data-id='${p.id}' data-d='1'>+</button>
                </div>
            </div>
            <div style='text-align:right'>
                <div>${p.price===0? 'Free' : '$'+(p.price*ci.qty).toFixed(2)}</div>
                <div style='margin-top:8px'><button class='remove' data-id='${p.id}'>Remove</button></div>
            </div>`;
        itemsEl.appendChild(row);
        total += p.price * ci.qty;
    });

    $('#cartTotal').textContent = total.toFixed(2);
    $('#cartCount').textContent = cart.reduce((s,i)=>s+i.qty,0);

    $all('.qty').forEach(b=>b.addEventListener('click',e=>{
        const id = Number(e.currentTarget.dataset.id); const d = Number(e.currentTarget.dataset.d); changeQty(id,d);
    }));
    $all('.remove').forEach(b=>b.addEventListener('click',e=>removeItem(Number(e.currentTarget.dataset.id))));
}

function checkout(){
    if(!currentUser){ alert('Please log in to checkout.'); return; }
    if(cart.length===0){ alert('Your cart is empty'); return; }
    // Simulate checkout
    alert('Checkout simulated. Thank you!');
    cart = []; saveCart(); renderCart(); closeCart();
}

function saveCart(){ localStorage.setItem('mini-store-cart',JSON.stringify(cart)); }
function loadCart(){ try{return JSON.parse(localStorage.getItem('mini-store-cart'))||[];}catch(e){return []} }

function debounce(fn,ms){let t; return (...a)=>{clearTimeout(t); t=setTimeout(()=>fn(...a),ms)}}

// Auth functions
function checkAuth(){
    return fetch('api/check_session.php')
    .then(r => r.json())
    .then(data => {
        if(data.logged_in){
            currentUser = data.user;
        } else {
            // Fallback to localStorage if server is unavailable
            const user = localStorage.getItem('ps-user');
            if(user) currentUser = JSON.parse(user);
        }
    })
    .catch(() => {
        // Fallback to localStorage if server is unavailable
        const user = localStorage.getItem('ps-user');
        if(user) currentUser = JSON.parse(user);
    });
}

function saveUser(user){ 
    localStorage.setItem('ps-user', JSON.stringify(user)); 
    currentUser = user; 
    renderAuthUI(); 
}

function logout(){ 
    // Logout from server
    fetch('api/logout.php', {method: 'POST'}).catch(() => {});
    localStorage.removeItem('ps-user'); 
    currentUser = null; 
    renderAuthUI(); 
}

function signup(signupData){
    fetch('api/signup.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(signupData)
    })
    .then(r => r.json())
    .then(data => {
        if(data.success){
            saveUser(data.user);
            closeAuthModal();
            showMainContent();
        } else {
            alert(data.message || 'Signup failed');
        }
    })
    .catch(() => alert('Signup failed'));
}

function login(identifier, password){
    fetch('api/login.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({identifier, password})
    })
    .then(r => r.json())
    .then(data => {
        if(data.success){
            saveUser(data.user);
            closeAuthModal();
            showMainContent();
        } else {
            alert(data.message || 'Login failed');
        }
    })
    .catch(() => alert('Login failed'));
}

function showMainContent(){
    document.body.classList.remove('auth-required');
    renderCollections();
    renderCategories();
    renderProducts();
    renderWorks();
    renderJobs();
    renderCart();
    renderAuthUI();
    setupListeners();
}

function renderAuthUI(){
    const controls = $('#controls');
    if(currentUser){
        controls.innerHTML = `
            <select id="langSelect">
                <option value="en">English</option>
                <option value="ar">العربية</option>
                <option value="fr">Français</option>
            </select>
            <button id="chatBtn">${t('aiAssistant')}</button>
            <span>${t('welcome')}, ${currentUser.username}!</span>
            <button id="profileBtn">${t('profile')}</button>
            <button id="logoutBtn">${t('logout')}</button>
            <button id="cartBtn" class="cart-btn">${t('cart')} (<span id="cartCount">0</span>)</button>
        `;
    } else {
        controls.innerHTML = `
            <select id="langSelect">
                <option value="en">English</option>
                <option value="ar">العربية</option>
                <option value="fr">Français</option>
            </select>
            <button id="chatBtn">${t('aiAssistant')}</button>
            <button id="loginBtn">${t('login')}</button>
            <button id="signupBtn">${t('signup')}</button>
            <button id="cartBtn" class="cart-btn">${t('cart')} (<span id="cartCount">0</span>)</button>
        `;
    }
    $('#langSelect').value = currentLang;
    $('#cartCount').textContent = cart.reduce((s,i)=>s+i.qty,0);
    setupAuthListeners();
}

function setupAuthListeners(){
    $('#loginBtn')?.addEventListener('click', openLoginModal);
    $('#signupBtn')?.addEventListener('click', openSignupModal);
    $('#logoutBtn')?.addEventListener('click', logout);
    $('#profileBtn')?.addEventListener('click', openProfileModal);
    $('#chatBtn')?.addEventListener('click', openChatModal);
    $('#langSelect')?.addEventListener('change', (e) => setLanguage(e.target.value));
    $('#closeAuthModal')?.addEventListener('click', closeAuthModal);
    $('#closeChatModal')?.addEventListener('click', closeChatModal);
}

function openLoginModal(){
    const modal = $('#authModal');
    const body = $('#authBody');
    body.innerHTML = `
        <form class="auth-form" id="loginForm">
            <h2>Login</h2>
            <button type="button" id="googleLogin" class="oauth-btn">Login with Google</button>
            <button type="button" id="facebookLogin" class="oauth-btn">Login with Facebook</button>
            <hr style="margin:20px 0">
            <div class="login-tabs">
                <button type="button" id="loginTabUsername" class="tab-btn active">Username</button>
                <button type="button" id="loginTabEmail" class="tab-btn">Email</button>
                <button type="button" id="loginTabPhone" class="tab-btn">Phone</button>
            </div>
            <input type="text" id="loginIdentifier" placeholder="Username" required>
            <input type="password" id="loginPassword" placeholder="Password" required>
            <button type="submit">Login</button>
            <p style="text-align:center;margin:10px 0"><a href="#" id="switchToSignup">Don't have an account? Sign up</a></p>
        </form>
    `;
    modal.setAttribute('aria-hidden','false');

    // Tab switching logic
    const tabs = ['loginTabUsername', 'loginTabEmail', 'loginTabPhone'];
    const placeholders = ['Username', 'Email', 'Phone Number'];
    tabs.forEach((tabId, index) => {
        $(`#${tabId}`).addEventListener('click', () => {
            tabs.forEach(t => $(`#${t}`).classList.remove('active'));
            $(`#${tabId}`).classList.add('active');
            $('#loginIdentifier').placeholder = placeholders[index];
            $('#loginIdentifier').type = index === 1 ? 'email' : 'text';
        });
    });

    $('#loginForm').addEventListener('submit', e=>{
        e.preventDefault();
        const identifier = $('#loginIdentifier').value;
        const password = $('#loginPassword').value;
        login(identifier, password);
    });
    $('#switchToSignup').addEventListener('click', e=>{
        e.preventDefault();
        openSignupModal();
    });
    $('#googleLogin').addEventListener('click', ()=>{ window.location.href = '/login/google'; });
    $('#facebookLogin').addEventListener('click', ()=>{ window.location.href = '/login/facebook'; });
}

function openSignupModal(){
    const modal = $('#authModal');
    const body = $('#authBody');
    body.innerHTML = `
        <form class="auth-form" id="signupForm">
            <h2>Sign Up</h2>
            <button type="button" id="googleSignup" class="oauth-btn">Sign up with Google</button>
            <button type="button" id="facebookSignup" class="oauth-btn">Sign up with Facebook</button>
            <hr style="margin:20px 0">
            <div class="signup-tabs">
                <button type="button" id="signupTabUsername" class="tab-btn active">Username</button>
                <button type="button" id="signupTabEmail" class="tab-btn">Email</button>
                <button type="button" id="signupTabPhone" class="tab-btn">Phone</button>
            </div>
            <input type="text" id="signupIdentifier" placeholder="Username" required>
            <input type="password" id="signupPassword" placeholder="Password" required>
            <label><input type="checkbox" id="notRobot" required> I'm not a robot</label>
            <button type="submit">Sign Up</button>
            <p style="text-align:center;margin:10px 0"><a href="#" id="switchToLogin">Already have an account? Login</a></p>
        </form>
    `;
    modal.setAttribute('aria-hidden','false');

    // Tab switching logic
    const tabs = ['signupTabUsername', 'signupTabEmail', 'signupTabPhone'];
    const placeholders = ['Username', 'Email', 'Phone Number'];
    tabs.forEach((tabId, index) => {
        $(`#${tabId}`).addEventListener('click', () => {
            tabs.forEach(t => $(`#${t}`).classList.remove('active'));
            $(`#${tabId}`).classList.add('active');
            $('#signupIdentifier').placeholder = placeholders[index];
            $('#signupIdentifier').type = index === 1 ? 'email' : 'text';
        });
    });

    $('#signupForm').addEventListener('submit', e=>{
        e.preventDefault();
        const identifier = $('#signupIdentifier').value;
        const password = $('#signupPassword').value;
        const notRobot = $('#notRobot').checked;
        if(!notRobot) return alert('Please confirm you are not a robot.');

        // Determine which field to use based on active tab
        const activeTab = document.querySelector('.signup-tabs .tab-btn.active').id;
        let signupData = { password };

        if (activeTab === 'signupTabUsername') {
            signupData.username = identifier;
        } else if (activeTab === 'signupTabEmail') {
            signupData.email = identifier;
        } else if (activeTab === 'signupTabPhone') {
            signupData.phone_number = identifier;
        }

        signup(signupData);
    });
    $('#switchToLogin').addEventListener('click', e=>{
        e.preventDefault();
        openLoginModal();
    });
    $('#googleSignup').addEventListener('click', ()=>{ window.location.href = '/login/google'; });
    $('#facebookSignup').addEventListener('click', ()=>{ window.location.href = '/login/facebook'; });
}

function openProfileModal(){
    const modal = $('#authModal');
    const body = $('#authBody');
    body.innerHTML = `
        <div class="profile-container">
            <h2>${t('yourProfile')}</h2>
            <div class="profile-section">
                <div class="profile-photo-section">
                    <img id="profilePhoto" src="/logo.svg" alt="Profile Photo" class="profile-photo">
                    <input type="file" id="photoUpload" accept="image/*" style="display:none">
                    <button id="uploadPhotoBtn" class="btn-secondary">${t('uploadPhoto')}</button>
                </div>
                <div class="profile-info">
                    <p><strong>${t('username')}:</strong> ${currentUser.username}</p>
                    <p><strong>${t('email')}:</strong> ${currentUser.email}</p>
                </div>
            </div>
            
            <div class="profile-section">
                <h3>${t('changePassword')}</h3>
                <form id="changePasswordForm" class="auth-form">
                    <input type="password" id="currentPassword" placeholder="${t('currentPassword')}" required>
                    <input type="password" id="newPassword" placeholder="${t('newPassword')}" required>
                    <input type="password" id="confirmPassword" placeholder="${t('confirmPassword')}" required>
                    <button type="submit" class="btn-primary">${t('changePassword')}</button>
                </form>
            </div>
            
            <div class="profile-section">
                <h3>${t('forgotPassword')}</h3>
                <form id="forgotPasswordForm" class="auth-form">
                    <input type="email" id="resetEmail" placeholder="${t('email')}" required>
                    <button type="submit" class="btn-secondary">${t('resetPassword')}</button>
                </form>
            </div>
            
            <div class="profile-section">
                <h3>${t('deleteAccount')}</h3>
                <form id="deleteAccountForm" class="auth-form">
                    <p style="color: #dc3545; font-size: 14px; margin-bottom: 10px;">${t('deleteAccountWarning')}</p>
                    <input type="password" id="deletePassword" placeholder="${t('enterPasswordToDelete')}" required>
                    <button type="submit" class="btn-danger">${t('deleteAccount')}</button>
                </form>
            </div>
        </div>
    `;
    modal.setAttribute('aria-hidden','false');
    
    // Load profile photo
    fetch('api/user_profile.php')
    .then(r => r.json())
    .then(data => {
        if (data.photo_url) {
            $('#profilePhoto').src = data.photo_url;
        }
    })
    .catch(() => {});    // Fetch linked accounts
    fetch('api/linked_accounts.php')
        .then(r => r.json())
        .then(providers => {
            $('#linkedAccounts').innerHTML = providers.length ? providers.map(p => `<span class="linked-provider">${p}</span>`).join('') : t('none');
        })
        .catch(() => $('#linkedAccounts').innerHTML = t('errorLoading'));
    
    // Event listeners
    $('#uploadPhotoBtn').addEventListener('click', () => $('#photoUpload').click());
    $('#photoUpload').addEventListener('change', uploadPhoto);
    $('#changePasswordForm').addEventListener('submit', changePassword);
    $('#forgotPasswordForm').addEventListener('submit', forgotPassword);
    $('#deleteAccountForm').addEventListener('submit', deleteAccount);
    $('#linkGoogle').addEventListener('click', () => { window.location.href = '/login/google'; });
    $('#linkFacebook').addEventListener('click', () => { window.location.href = '/login/facebook'; });
}

function uploadPhoto(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    const formData = new FormData();
    formData.append('photo', file);
    
    fetch('api/upload_profile_photo.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            $('#profilePhoto').src = data.photo_url;
            alert(t('photoUploaded'));
        } else {
            alert(data.message || t('uploadError'));
        }
    })
    .catch(() => alert(t('uploadError')));
}

function changePassword(e) {
    e.preventDefault();
    const current = $('#currentPassword').value;
    const newPass = $('#newPassword').value;
    const confirm = $('#confirmPassword').value;
    
    if (newPass !== confirm) {
        alert(t('passwordMismatch'));
        return;
    }
    
    fetch('api/change_password.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({
            current_password: current,
            new_password: newPass
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(t('passwordChanged'));
            $('#changePasswordForm').reset();
        } else {
            alert(data.message || t('passwordChangeError'));
        }
    })
    .catch(() => alert(t('passwordChangeError')));
}

function forgotPassword(e) {
    e.preventDefault();
    const email = $('#resetEmail').value;
    
    fetch('api/forgot_password.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({email: email})
    })
    .then(r => r.json())
    .then(data => {
        alert(data.message || t('resetEmailSent'));
        $('#forgotPasswordForm').reset();
    })
    .catch(() => alert(t('resetError')));
}

function deleteAccount(e) {
    e.preventDefault();
    
    const password = $('#deletePassword').value;
    if (!password) {
        alert(t('passwordRequired'));
        return;
    }
    
    if (!confirm(t('confirmDeleteAccount'))) {
        return;
    }
    
    fetch('api/delete_account.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify({password: password})
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert(t('accountDeleted'));
            // Redirect to home page and clear local storage
            localStorage.removeItem('ps-user');
            currentUser = null;
            closeAuthModal();
            location.reload();
        } else {
            alert(data.message || t('deleteAccountError'));
        }
    })
    .catch(() => alert(t('deleteAccountError')));
}

document.addEventListener('click',e=>{
    if(e.target.matches('.modal')) closeModal();
    if(e.target.matches('#authModal')) closeAuthModal();
});

window.addEventListener('load',init);
