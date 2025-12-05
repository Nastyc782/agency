package com.dma.app.controller;

import com.dma.app.service.ApiClient;
import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import jakarta.servlet.http.HttpSession;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestParam;

@Controller
public class KycController {

    private final ApiClient apiClient;
    private final ObjectMapper objectMapper = new ObjectMapper();

    public KycController(ApiClient apiClient) {
        this.apiClient = apiClient;
    }

    @GetMapping("/user/kyc")
    public String viewKyc(HttpSession session, Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        try {
            String json = apiClient.get("/user/kyc", token).block();
            JsonNode root = objectMapper.readTree(json);
            model.addAttribute("kyc", root.path("kyc"));
        } catch (Exception e) {
            model.addAttribute("error", "Failed to load KYC: " + e.getMessage());
        }

        return "user/kyc";
    }

    @PostMapping("/user/kyc")
    public String submitKyc(@RequestParam String full_name,
                            @RequestParam String national_id,
                            @RequestParam String document_type,
                            @RequestParam String document_image,
                            @RequestParam String selfie_image,
                            HttpSession session,
                            Model model) {
        String token = (String) session.getAttribute("jwt");
        if (token == null || token.isEmpty()) return "redirect:/auth/login";

        try {
            var body = new java.util.HashMap<String, Object>();
            body.put("full_name", full_name);
            body.put("national_id", national_id);
            body.put("document_type", document_type);
            body.put("document_image", document_image);
            body.put("selfie_image", selfie_image);

            apiClient.post("/user/kyc", body, token).block();
        } catch (Exception e) {
            model.addAttribute("error", "Failed to submit KYC: " + e.getMessage());
        }
        return "redirect:/user/kyc";
    }
}


