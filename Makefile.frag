.PHONY: regenerate-arginfo
regenerate-arginfo:
	$(PHP_EXECUTABLE) $(top_srcdir)/build/gen_stub.php -f \
		$(srcdir)/php_memcached.stub.php
	@# gen_stub.php drops array types from PHP 7 arginfo; restore the ones
	@# that memcached 3.1.x declared.
	@set -e; \
	header=$(srcdir)/php_memcached_legacy_arginfo.h; \
	for fix in addServers:servers \
	    getMulti:keys getMultiByKey:keys \
	    getDelayed:keys getDelayedByKey:keys \
	    setMulti:items setMultiByKey:items; do \
	    method=$${fix%:*}; \
	    arg=$${fix#*:}; \
	    begin="^ZEND_BEGIN_ARG_INFO_EX(arginfo_class_Memcached_$$method,"; \
	    end="^ZEND_END_ARG_INFO()"; \
	    from="ZEND_ARG_INFO(0, $$arg)"; \
	    to="ZEND_ARG_ARRAY_INFO(0, $$arg, 0)"; \
	    sed "/$$begin/,/$$end/s/$$from/$$to/" "$$header" > "$$header.tmp"; \
	    if cmp -s "$$header" "$$header.tmp"; then \
	        rm -f "$$header.tmp"; \
	        echo "Cannot restore array type of $$method() $$arg" >&2; \
	        exit 1; \
	    fi; \
	    mv "$$header.tmp" "$$header"; \
	done
