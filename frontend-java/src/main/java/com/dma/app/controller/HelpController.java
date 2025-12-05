package com.dma.app.controller;

import org.springframework.stereotype.Controller;
import org.springframework.web.bind.annotation.GetMapping;

@Controller
public class HelpController {

    @GetMapping("/user/learn")
    public String learn() {
        return "user/learn";
    }

    @GetMapping("/user/faq")
    public String faq() {
        return "user/faq";
    }

    @GetMapping("/user/terms")
    public String terms() {
        return "user/terms";
    }
}


