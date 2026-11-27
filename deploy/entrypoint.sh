#!/bin/sh
# App container entrypoint. The steps live in sunlitlabs/foundation (docker/lib.sh);
# add app-specific steps between them.
set -eu

FDN_NAME=app
. /app/vendor/sunlitlabs/foundation/docker/lib.sh

fdn_boot
fdn_warn_app_url
fdn_optimize
fdn_queue_worker
fdn_scheduler
fdn_serve
