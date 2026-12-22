# Demo-only Fuseki image (ephemeral storage on free tier). Do NOT treat as persistent production store.
FROM eclipse-temurin:21-jre-alpine
ARG JENA_VERSION=5.6.0
WORKDIR /opt/fuseki
RUN apk add --no-cache curl tar \
    && curl -fsSL -o /tmp/jena-fuseki.tar.gz https://downloads.apache.org/jena/binaries/apache-jena-fuseki-${JENA_VERSION}.tar.gz \
    && tar -xzf /tmp/jena-fuseki.tar.gz -C /opt/fuseki --strip-components=1 \
    && rm -f /tmp/jena-fuseki.tar.gz \
    && mkdir -p /fuseki-base/databases/pao
COPY ontology /opt/fuseki/ontology
ENV PORT=3030
EXPOSE 3030
# Demo: in-memory/update dataset. For read-only file-backed demo, mount config/databases.
CMD ["sh","-c","/opt/fuseki/fuseki-server --port=${PORT} --mem --update /pao"]
