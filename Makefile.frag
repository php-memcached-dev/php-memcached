.PHONY: regenerate-arginfo
regenerate-arginfo:
	@$(PHP_EXECUTABLE) -r 'if (PHP_VERSION_ID < 80600 || PHP_VERSION_ID >= 80700) { fwrite(STDERR, "Use PHP 8.6 and phpize 8.6 to regenerate arginfo.\n"); exit(1); }'
	$(PHP_EXECUTABLE) $(top_srcdir)/build/gen_stub.php -f $(srcdir)/php_memcached.stub.php
	@# The generator drops array types from PHP 7 arginfo; restore those declared by 3.1.x.
	@set -e; header="$(srcdir)/php_memcached_legacy_arginfo.h"; cp "$$header" "$$header.tmp"; \
	for fix in addServers:servers getMulti:keys getMultiByKey:keys getDelayed:keys getDelayedByKey:keys setMulti:items setMultiByKey:items; do \
		method=$${fix%%:*}; arg=$${fix#*:}; \
		sed "/^ZEND_BEGIN_ARG_INFO_EX(arginfo_class_Memcached_$$method,/,/^ZEND_END_ARG_INFO()/s/ZEND_ARG_INFO(0, $$arg)/ZEND_ARG_ARRAY_INFO(0, $$arg, 0)/" "$$header.tmp" > "$$header.tmp2"; \
		if cmp -s "$$header.tmp" "$$header.tmp2"; then \
			echo "Could not restore the array type of Memcached::$$method() parameter $$arg" >&2; rm -f "$$header.tmp" "$$header.tmp2"; exit 1; \
		fi; \
		mv "$$header.tmp2" "$$header.tmp"; \
	done; \
	mv "$$header.tmp" "$$header"
