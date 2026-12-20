#!/usr/bin/env bash
# Finds code that bypasses the tenant Global Scope. Run from the project root.
#   bash docs/saas-kit/tools/find_tenant_risks.sh [paths...]   (default: app Modules)
PATHS="${*:-app Modules}"
echo "== Raw queries (need ->where('tenant_id', tenancy()->id()))"
grep -rn --include=*.php -E "DB::(table|select|statement|insert|update|delete)\(" $PATHS | grep -v -E "CommandFiles|/vendor/"
echo; echo "== truncate() (wipes EVERY tenant's rows)"
grep -rn --include=*.php -E "truncate\(\)" $PATHS | grep -v CommandFiles
echo; echo "== unique: / exists: validation (use Rule::unique()->where / tenant_exists())"
grep -rn --include=*.php -E "unique:|exists:|Rule::unique\(|Rule::exists\(" $PATHS | grep -v -E "tenant_id|tenant_exists"
echo; echo "== withoutGlobalScope(s)"
grep -rn --include=*.php -E "withoutGlobalScopes?\(" $PATHS
echo; echo "== Cache keys (must be tenant_key(...))"
grep -rn --include=*.php -E "Cache::(remember|rememberForever|put|get|forget)\(" $PATHS | grep -v tenant_key
echo; echo "== require_once / include_once in route files (routes vanish in 2nd app instance)"
grep -rn --include=*.php -E "(require|include)_once" routes $PATHS | grep -i route
echo; echo "== Client-sent prices (recalculate on the server)"
grep -rn --include=*.php -E "'(unit_price|total_amount|subtotal|total_price)'\s*=>\s*'required" $PATHS
