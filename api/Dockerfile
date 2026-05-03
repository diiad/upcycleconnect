FROM golang:1.24-alpine AS builder
WORKDIR /app
COPY go.mod go.sum ./
RUN go mod download
COPY . .
RUN CGO_ENABLED=0 go build -o /api-bin .

FROM alpine:3.20
COPY --from=builder /api-bin /app/api
EXPOSE 8080
CMD ["/app/api"]
