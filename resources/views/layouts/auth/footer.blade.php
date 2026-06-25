<footer class="content-footer footer bg-footer-theme">
    <div class="container-xxl">
        <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
            <div class="text-body">
                Copyright &copy;
                {{ date('Y') }} Developed and maintained by
                <a href="{{ config('app.developer.portfolio_url') }}" class="text-muted" target="_blank" rel="noopener">
                    {{ config('app.developer.name') }}
                </a>
                <span class="mx-1">|</span>
                <a href="{{ config('app.developer.github_url') }}" class="text-muted" target="_blank" rel="noopener">
                    GitHub
                </a>
            </div>
            <div class="d-none d-lg-inline-block">
            </div>
        </div>
    </div>
</footer>
