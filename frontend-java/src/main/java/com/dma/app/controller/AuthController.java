package com.dma.app.controller;

import com.dma.app.dto.UserDto;
import com.dma.app.service.ApiClient;
import com.fasterxml.jackson.databind.JsonNode;
import com.fasterxml.jackson.databind.ObjectMapper;
import jakarta.servlet.http.HttpSession;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RequestParam;

@Controller
@RequestMapping("/auth")
public class AuthController {

    private final ApiClient apiClient;
    private final ObjectMapper objectMapper = new ObjectMapper();

    public AuthController(ApiClient apiClient) {
        this.apiClient = apiClient;
    }

    @GetMapping("/login")
    public String loginPage() {
        return "auth/login";
    }

    @PostMapping("/login")
    public String doLogin(@RequestParam String phone,
                          @RequestParam String password,
                          HttpSession session,
                          Model model) {
        try {
            var body = new java.util.HashMap<String, Object>();
            body.put("phone", phone);
            body.put("password", password);

            String responseJson = apiClient.post("/auth/login", body, null).block();
            JsonNode root = objectMapper.readTree(responseJson);

            String token = root.path("token").asText(null);
            JsonNode userNode = root.path("user");
            String role = userNode.path("role").asText("user");

            if (token == null || token.isEmpty()) {
                model.addAttribute("error", "Invalid response from backend");
                return "auth/login";
            }

            UserDto userDto = objectMapper.treeToValue(userNode, UserDto.class);

            session.setAttribute("jwt", token);
            session.setAttribute("userRole", role);
            session.setAttribute("userDto", userDto);

            if ("admin".equalsIgnoreCase(role)) {
                return "redirect:/admin/dashboard";
            }
            return "redirect:/user/dashboard";
        } catch (Exception ex) {
            model.addAttribute("error", "Login failed: " + ex.getMessage());
            return "auth/login";
        }
    }

    @GetMapping("/logout")
    public String logout(HttpSession session) {
        session.invalidate();
        return "redirect:/auth/login";
    }
}
