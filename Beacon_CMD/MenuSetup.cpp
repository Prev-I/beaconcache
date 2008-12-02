#include "menu.h"
void Menu::MainSetupPanel(Menu *sub)
{
     sub->SetupCompleted = true;
     text("GWC", 2, 1);
     text("UHC", 2, 1);
     text("UKHL", 2, 1);
     text("Back", 2, 1);
     text("Command: ", 0, 0);
     while(true) {
         InputLine(this);       //Grab input:
         if (stricmp(sub->LastCommand.c_str(), "Back") == 0)
         {
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "GWC") == 0)
         {
              text(INC_SECTION, 1, 1);
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "UHC") == 0)
         {
              text(INC_SECTION, 1, 1);
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else if (stricmp(sub->LastCommand.c_str(), "UKHL") == 0)
         {
              text(INC_SECTION, 1, 1);
              text(REVERT_MENU, 1, 2); 
              sub->level = home;
              MainSwitchPanel(this);
              break;
         }
         else
         {
               text(RETRY_INPUT, 1, 0); 
         }
     }
}
