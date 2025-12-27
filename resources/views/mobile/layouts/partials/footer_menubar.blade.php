<!-- Menubar -->
<div class="menubar-area footer-fixed">
    <div class="toolbar-inner menubar-nav">
        <a href="{{ route('mobile.index') }}" class="nav-link @if(request()->routeIs('mobile.index')) active @endif">
            <i class="fi fi-rr-home"></i>
        </a>
        
        <!-- Option 1: Icône de package/boîte -->
        <a href="{{ route('mobile.packs.index') }}" class="nav-link @if(request()->routeIs('mobile.packs.index')) active @endif">
            <i class="fi fi-rr-box"></i>
        </a>
        
        <a href="{{ route('mobile.dashboard.orders.index') }}" class="nav-link @if(request()->routeIs('mobile.dashboard.orders.index')) active @endif">
            <i class="fi fi-rr-shopping-cart"></i>
        </a>
        <a href="{{ route('mobile.users.show') }}" class="nav-link @if(request()->routeIs('mobile.users.show')) active @endif">
            <i class="fi fi-rr-user"></i>
        </a>
    </div>
</div>
<!-- Menubar -->


<a href="https://wa.me/22941186808" class="whatsapp-float" target="_blank">
    <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" fill="white" viewBox="0 0 24 24">
        <path d="M12.04 2C6.59 2 2.15 6.44 2.15 11.89c0 2.09.63 4.02 1.82 5.7L2 22l4.55-1.94c1.63.89 3.46 1.36 5.49 1.36 5.45 0 9.89-4.44 9.89-9.89C21.93 6.44 17.49 2 12.04 2zm0 17.85c-1.76 0-3.39-.47-4.84-1.36l-.35-.21-2.7 1.15.57-2.85-.18-.29a8.05 8.05 0 01-1.3-4.39c0-4.43 3.61-8.04 8.05-8.04 4.44 0 8.05 3.61 8.05 8.04 0 4.46-3.61 8.05-8.05 8.05zm4.49-6.03c-.24-.12-1.43-.71-1.65-.79-.22-.08-.38-.12-.54.12-.16.24-.62.79-.76.95-.14.16-.28.18-.52.06-.24-.12-1.01-.37-1.93-1.18-.71-.63-1.19-1.41-1.33-1.65-.14-.24-.01-.37.11-.49.11-.11.24-.28.37-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.54-1.3-.74-1.78-.2-.48-.4-.41-.54-.42h-.46c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2s.86 2.33.98 2.49c.12.16 1.69 2.58 4.1 3.63.57.25 1.01.39 1.35.5.57.18 1.09.15 1.5.09.46-.07 1.43-.58 1.63-1.14.2-.56.2-1.04.14-1.14-.06-.1-.22-.16-.46-.28z"/>
    </svg>
</a>

<style>
    .whatsapp-float{
        position: fixed;
        width: 30px;
        height: 30px;
        bottom: 40px;
        right: 10px;
        background-color: #25d366;
        color: #FFF;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.2);
        z-index: 1000;
        text-decoration: none;
    }
</style>