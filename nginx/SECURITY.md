## ATT-2 Fix: Nginx Basic Auth on /admin/

Add to socialnet.conf inside server {} block:

    location ^~ /admin/ {
    	auth_basic "Admin Area";
    	auth_basic_user_file /etc/nginx/.htpasswd;
    	try_files $uri $uri/ =404;

    	# Process PHP files inside /admin/
    	location ~ \.php$ {
        	include        snippets/fastcgi-php.conf;
        	fastcgi_pass   unix:/run/php/php8.3-fpm.sock;
        	fastcgi_param  SCRIPT_FILENAME $document_root$fastcgi_script_name;
        	include        fastcgi_params;
    	}
    }	

Then run:
    sudo htpasswd -c /etc/nginx/.htpasswd adminuser
    sudo systemctl reload nginx
