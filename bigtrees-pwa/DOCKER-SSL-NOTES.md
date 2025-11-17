# Docker SSL Configuration Notes

## Common SSL Issues with Next.js in Docker

If SSL is not working in your Docker deployment, check the following:

### 1. Reverse Proxy Configuration

If you're using a reverse proxy (nginx, Traefik, etc.) in front of Next.js:

**Next.js needs to trust the proxy:**
```typescript
// In next.config.ts, add:
const nextConfig: NextConfig = {
  // ... other config
  // Trust proxy headers from reverse proxy
  experimental: {
    serverActions: {
      bodySizeLimit: '2mb',
    },
  },
};
```

**Environment variables for Docker:**
```bash
# Set these in your Docker environment
NODE_ENV=production
PORT=3000
HOSTNAME=0.0.0.0
```

### 2. Security Headers

The `next.config.ts` now includes security headers that enforce HTTPS:
- `Strict-Transport-Security` - Forces HTTPS
- `Content-Security-Policy` - Prevents mixed content
- Other security headers

### 3. PWA Service Worker

The service worker must be served over HTTPS. Make sure:
- Your reverse proxy terminates SSL
- Next.js receives the `X-Forwarded-Proto: https` header
- The manifest.json has proper `scope` and `start_url`

### 4. Docker Compose Example

If using Docker Compose with nginx:

```yaml
services:
  nextjs:
    build: .
    environment:
      - NODE_ENV=production
      - PORT=3000
    networks:
      - app-network

  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./nginx.conf:/etc/nginx/nginx.conf
      - ./ssl:/etc/nginx/ssl
    depends_on:
      - nextjs
    networks:
      - app-network
```

**nginx.conf should include:**
```nginx
location / {
    proxy_pass http://nextjs:3000;
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection 'upgrade';
    proxy_set_header Host $host;
    proxy_set_header X-Real-IP $remote_addr;
    proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
    proxy_set_header X-Forwarded-Proto $scheme;
    proxy_cache_bypass $http_upgrade;
}
```

### 5. Check Your Deployment

Common issues:
- ✅ SSL certificate is valid
- ✅ Port 443 is open
- ✅ Reverse proxy is forwarding `X-Forwarded-Proto: https`
- ✅ Next.js is receiving the correct headers
- ✅ Service worker is being served over HTTPS
- ✅ No mixed content warnings in browser console

### 6. Testing

To test if headers are working:
```bash
curl -I https://your-domain.com
```

Look for:
- `Strict-Transport-Security` header
- `X-Forwarded-Proto: https` (if behind proxy)
- No `Content-Security-Policy` violations

### 7. Debugging

Enable Next.js debug logging:
```bash
DEBUG=* next start
```

Or check browser console for:
- Service worker registration errors
- Mixed content warnings
- CSP violations

