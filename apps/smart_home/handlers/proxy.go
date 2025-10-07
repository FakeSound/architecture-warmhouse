package handlers

import (
	"log"
	"net/http"
	"net/http/httputil"
	"net/url"
	"strings"

	"github.com/gin-gonic/gin"
)

// NewProxy создает прокси-хендлер для указанного URL.
func NewProxy(targetURL string) gin.HandlerFunc {
	target, err := url.Parse(targetURL)
	if err != nil {
		log.Fatalf("Invalid target URL for proxy: %v", err)
	}

	proxy := httputil.NewSingleHostReverseProxy(target)

	// Модифицируем запрос перед отправкой
	proxy.Director = func(req *http.Request) {
		req.URL.Scheme = target.Scheme
		req.URL.Host = target.Host

		req.URL.Path = strings.TrimPrefix(req.URL.Path, "/api/v1")

		log.Printf("Proxying request to: %s", req.URL.String())
	}

	return func(c *gin.Context) {
		proxy.ServeHTTP(c.Writer, c.Request)
	}
}
