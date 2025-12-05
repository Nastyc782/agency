package com.dma.app.service;

import org.springframework.beans.factory.annotation.Value;
import org.springframework.http.HttpHeaders;
import org.springframework.stereotype.Service;
import org.springframework.web.reactive.function.client.WebClient;
import reactor.core.publisher.Mono;

@Service
public class ApiClient {

    private final WebClient webClient;

    public ApiClient(@Value("${dma.backend.url}") String backendUrl) {
        this.webClient = WebClient.builder()
                .baseUrl(backendUrl)
                .build();
    }

    public Mono<String> post(String path, Object body, String token) {
        return webClient.post()
                .uri(path)
                .header(HttpHeaders.AUTHORIZATION, token != null ? "Bearer " + token : "")
                .bodyValue(body)
                .retrieve()
                .bodyToMono(String.class);
    }

    public Mono<String> get(String path, String token) {
        return webClient.get()
                .uri(path)
                .header(HttpHeaders.AUTHORIZATION, token != null ? "Bearer " + token : "")
                .retrieve()
                .bodyToMono(String.class);
    }
}


