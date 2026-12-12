FROM php:8.3-fpm AS client
WORKDIR /app

ADD --checksum=sha256:dae9c178e86e09240e58721cdb46a81ac96ae1dc6a870d1b1bb9ffaee3c6d3fe https://cdn.jsdelivr.net/npm/vue@3.5.22/dist/vue.global.prod.js vue.js
ADD --checksum=sha256:61207a40ffc02a42d1e50143651c121beab70ed413c934c1ff84fa263ba436b0 https://cdn.jsdelivr.net/npm/@picocss/pico@2.1.1/css/pico.classless.min.css pico.css
COPY index.html app.js ./
STOPSIGNAL SIGTERM
CMD ["php", "-S", "0.0.0.0:8000"]

FROM client AS server
COPY api.php ./
RUN sed -i 's/data-storage="local"/data-storage="server"/' index.html
