package com.verifypay

import android.app.Application
import android.content.Context
import android.util.Log

class VerifyPayApp : Application() {

    companion object {
        private lateinit var instance: VerifyPayApp
        val context: Context get() = instance.applicationContext
        private const val TAG = "VerifyPayApp"
    }

    override fun onCreate() {
        super.onCreate()
        instance = this
    }
}
