FROM node:18-alpine

WORKDIR /usr/src/app

COPY package*.json ./

RUN npm ci --silent

# Copy entrypoint
COPY docker/entrypoint/frontend-entrypoint.sh /usr/src/app/docker/entrypoint/frontend-entrypoint.sh
RUN chmod +x /usr/src/app/docker/entrypoint/frontend-entrypoint.sh

EXPOSE 3000

CMD ["/usr/src/app/docker/entrypoint/frontend-entrypoint.sh"]
