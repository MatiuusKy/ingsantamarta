#!/usr/bin/env python3
import os, sys
from http.server import HTTPServer, SimpleHTTPRequestHandler

PORT = int(sys.argv[1]) if len(sys.argv) > 1 else 3000
ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), "website_code", "baseWebsite")

os.chdir(ROOT)

class Handler(SimpleHTTPRequestHandler):
    def log_message(self, fmt, *args):
        print(f"[Santa Marta] {self.address_string()} — {fmt % args}")

print(f"[Santa Marta] Serving {ROOT}")
print(f"[Santa Marta] http://localhost:{PORT}")
HTTPServer(("", PORT), Handler).serve_forever()
