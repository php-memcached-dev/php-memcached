.PHONY: regenerate-arginfo
regenerate-arginfo:
	$(PHP_EXECUTABLE) $(top_srcdir)/build/gen_stub.php -f \
		$(srcdir)/php_memcached.stub.php
