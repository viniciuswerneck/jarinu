<?php

it('ships a root .htaccess that routes to public/ and blocks internal files', function () {
    $htaccess = file_get_contents(base_path('.htaccess'));

    expect($htaccess)->toContain('RewriteRule ^(.*)$ public/$1 [L]')
        ->and($htaccess)->toContain('Require all denied')
        ->and($htaccess)->toContain('env')
        ->and($htaccess)->toContain('Options -Indexes');
});

it('ships the Hostinger deploy script', function () {
    $script = file_get_contents(base_path('deploy/hostinger.sh'));

    expect($script)->toContain('ln -s "$PROJECT_DIR/public" "$PUBLIC_HTML"')
        ->and($script)->toContain('APP_DEBUG=false')
        ->and($script)->toContain('install --no-dev --optimize-autoloader')->not->toContain('rm -rf');
});
